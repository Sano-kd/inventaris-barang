<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockTransactionService
{
    /**
     * Membuat transaksi barang masuk atau keluar beserta detail dan perubahan stok.
     *
     * @param  array<string, mixed>  $data
     */
    public function createTransaction(array $data, int $userId): StockTransaction
    {
        return DB::transaction(function () use ($data, $userId) {
            $type = $data['type'];

            // Gabungkan quantity jika item_id yang sama dikirim lebih dari sekali
            $groupedItems = [];
            foreach ($data['items'] as $row) {
                $itemId = (int) $row['item_id'];
                $qty = (int) $row['quantity'];
                $unitPrice = array_key_exists('unit_price', $row) && $row['unit_price'] !== null && $row['unit_price'] !== ''
                    ? (float) $row['unit_price']
                    : null;

                if (! isset($groupedItems[$itemId])) {
                    $groupedItems[$itemId] = [
                        'item_id' => $itemId,
                        'quantity' => 0,
                        'unit_price' => $unitPrice,
                    ];
                }

                $groupedItems[$itemId]['quantity'] += $qty;
                if ($unitPrice !== null) {
                    $groupedItems[$itemId]['unit_price'] = $unitPrice;
                }
            }

            // Kunci baris items dengan lockForUpdate() sebelum cek dan ubah stok
            $itemIds = array_keys($groupedItems);
            $lockedItems = Item::query()
                ->whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($groupedItems as $itemId => $row) {
                $item = $lockedItems->get($itemId);

                if (! $item) {
                    throw ValidationException::withMessages([
                        'items' => ["Barang dengan ID {$itemId} tidak ditemukan."],
                    ]);
                }

                if ($type === 'keluar' && $item->stock < $row['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Stok barang [{$item->item_code}] {$item->name} tidak mencukupi. Tersedia: {$item->stock} {$item->unit}, diminta: {$row['quantity']} {$item->unit}.",
                        ],
                    ]);
                }
            }

            $transaction = StockTransaction::create([
                'transaction_code' => $this->generateTransactionCode($type),
                'user_id' => $userId,
                'supplier_id' => $type === 'masuk' ? ($data['supplier_id'] ?? null) : null,
                'type' => $type,
                'transaction_date' => $data['transaction_date'],
                'recipient' => $type === 'keluar' ? ($data['recipient'] ?? null) : null,
                'notes' => $data['notes'] ?? null,
                'status' => 'aktif',
            ]);

            foreach ($groupedItems as $itemId => $row) {
                $transaction->details()->create([
                    'item_id' => $itemId,
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                ]);

                $item = $lockedItems->get($itemId);
                if ($type === 'masuk') {
                    $item->increment('stock', $row['quantity']);
                } else {
                    $item->decrement('stock', $row['quantity']);
                }
            }

            return $transaction->load(['details.item.category', 'supplier', 'user']);
        });
    }

    /**
     * Membatalkan transaksi aktif dan mengembalikan stok barang secara aman.
     */
    public function cancelTransaction(StockTransaction $transaction): StockTransaction
    {
        return DB::transaction(function () use ($transaction) {
            $lockedTransaction = StockTransaction::query()
                ->with('details')
                ->whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTransaction->status === 'dibatalkan') {
                throw ValidationException::withMessages([
                    'transaction' => ['Transaksi ini sudah dibatalkan sebelumnya dan tidak dapat diproses ulang.'],
                ]);
            }

            $itemIds = $lockedTransaction->details->pluck('item_id')->unique()->values();
            $lockedItems = Item::query()
                ->whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($lockedTransaction->details as $detail) {
                $item = $lockedItems->get($detail->item_id);

                if (! $item) {
                    throw ValidationException::withMessages([
                        'transaction' => ["Barang terkait detail transaksi (ID {$detail->item_id}) tidak ditemukan."],
                    ]);
                }

                if ($lockedTransaction->type === 'masuk') {
                    // Membatalkan barang masuk berarti mengurangi kembali stok yang dulu ditambahkan
                    if ($item->stock < $detail->quantity) {
                        throw ValidationException::withMessages([
                            'transaction' => [
                                "Transaksi masuk tidak dapat dibatalkan karena stok [{$item->item_code}] {$item->name} saat ini ({$item->stock}) lebih kecil dari jumlah yang akan ditarik ({$detail->quantity}).",
                            ],
                        ]);
                    }
                    $item->decrement('stock', $detail->quantity);
                } else {
                    // Membatalkan barang keluar berarti mengembalikan stok barang
                    $item->increment('stock', $detail->quantity);
                }
            }

            $lockedTransaction->update([
                'status' => 'dibatalkan',
            ]);

            return $lockedTransaction->fresh(['details.item.category', 'supplier', 'user']);
        });
    }

    private function generateTransactionCode(string $type): string
    {
        $prefix = $type === 'masuk' ? 'TRX-IN' : 'TRX-OUT';
        $datePart = now()->format('Ymd');

        do {
            $randomPart = strtoupper(Str::random(5));
            $code = "{$prefix}-{$datePart}-{$randomPart}";
        } while (StockTransaction::query()->where('transaction_code', $code)->exists());

        return $code;
    }
}