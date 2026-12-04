<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();

        $lowStockItems = Item::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        // Daftar barang yang stoknya mencapai batas minimum
        $lowStockItemList = Item::with('category')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(10)
            ->get();

        // Periode grafik: 6 bulan terakhir termasuk bulan berjalan
        $startDate = now()->startOfMonth()->subMonths(5);
        $endDate = now()->endOfMonth();

        // Rekap jumlah unit barang masuk dan keluar
        // Hanya transaksi aktif yang dihitung
        $monthlyTransactions = DB::table('stock_transactions as st')
            ->join(
                'stock_transaction_details as std',
                'std.stock_transaction_id',
                '=',
                'st.id'
            )
            ->selectRaw(
                "DATE_FORMAT(st.transaction_date, '%Y-%m') as month"
            )
            ->selectRaw(
                "SUM(CASE WHEN st.type = 'masuk' THEN std.quantity ELSE 0 END) as total_masuk"
            )
            ->selectRaw(
                "SUM(CASE WHEN st.type = 'keluar' THEN std.quantity ELSE 0 END) as total_keluar"
            )
            ->where('st.status', 'aktif')
            ->whereBetween('st.transaction_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->groupByRaw(
                "DATE_FORMAT(st.transaction_date, '%Y-%m')"
            )
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // Menyiapkan data untuk grafik, termasuk bulan tanpa transaksi
        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $startDate->copy()->addMonths($i);
            $monthKey = $month->format('Y-m');

            $transaction = $monthlyTransactions->get($monthKey);

            $chartLabels[] = $month->locale('id')->translatedFormat('F Y');
            $chartMasuk[] = (int) ($transaction->total_masuk ?? 0);
            $chartKeluar[] = (int) ($transaction->total_keluar ?? 0);
        }

        // Mengambil 5 transaksi terbaru
        $latestTransactions = StockTransaction::with('supplier')
            ->withSum('details', 'quantity')
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalItems',
            'totalCategories',
            'totalSuppliers',
            'lowStockItems',
            'chartLabels',
            'chartMasuk',
            'chartKeluar',
            'lowStockItemList',
            'latestTransactions'
        ));
    }
}
