<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Services\StockTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function __construct(
        private readonly StockTransactionService $transactionService
    ) {}

    public function index(Request $request): View
    {
        $query = StockTransaction::query()
            ->with(['user', 'supplier', 'details.item'])
            ->latest('transaction_date')
            ->latest('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhere('recipient', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('details.item', fn ($iq) => $iq
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('type') && in_array($request->input('type'), ['masuk', 'keluar'], true)) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status') && in_array($request->input('status'), ['aktif', 'dibatalkan'], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->input('end_date'));
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request): View
    {
        $type = $request->input('type') === 'keluar' ? 'keluar' : 'masuk';
        $items = Item::query()->with('category')->orderBy('name')->get();
        $suppliers = Supplier::query()->orderBy('name')->get();

        return view('transactions.create', compact('type', 'items', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'transaction_date' => ['required', 'date'],
            'supplier_id' => [
                Rule::requiredIf(fn () => $request->input('type') === 'masuk'),
                'nullable',
                'exists:suppliers,id',
            ],
            'recipient' => [
                Rule::requiredIf(fn () => $request->input('type') === 'keluar'),
                'nullable',
                'string',
                'max:150',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $transaction = $this->transactionService->createTransaction(
                $validated,
                (int) $request->user()->id
            );
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->transaction_code} berhasil disimpan dan stok telah diperbarui.");
    }

    public function show(StockTransaction $transaction): View
    {
        $transaction->load(['user', 'supplier', 'details.item.category']);

        return view('transactions.show', compact('transaction'));
    }

    public function cancel(StockTransaction $transaction): RedirectResponse
    {
        try {
            $updated = $this->transactionService->cancelTransaction($transaction);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()
            ->route('transactions.show', $updated)
            ->with('success', "Transaksi {$updated->transaction_code} berhasil dibatalkan dan stok barang telah disesuaikan kembali.");
    }
}