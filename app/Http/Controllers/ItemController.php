<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')
            ->latest()
            ->paginate(10);

        return view('items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_code' => 'required|string|max:30|unique:items,item_code',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:30',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('items', 'item_code')->ignore($item->id),
            ],
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:30',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->stockTransactionDetails()->exists()) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
