<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stock(Request $request): View
    {
        $query = Item::query()
            ->with('category')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $stockFilter = $request->input('stock_status');
        if ($stockFilter === 'low') {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        } elseif ($stockFilter === 'empty') {
            $query->where('stock', '<=', 0);
        } elseif ($stockFilter === 'safe') {
            $query->whereColumn('stock', '>', 'minimum_stock');
        }

        $items = $query->paginate(20)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        $summary = [
            'total_items' => Item::query()->count(),
            'low_stock_count' => Item::query()->whereColumn('stock', '<=', 'minimum_stock')->count(),
            'out_of_stock_count' => Item::query()->where('stock', '<=', 0)->count(),
            'total_units' => (int) Item::query()->sum('stock'),
        ];

        return view('reports.stock', compact('items', 'categories', 'summary'));
    }
}