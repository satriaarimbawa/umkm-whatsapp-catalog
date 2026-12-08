<?php

namespace App\Http\Controllers;

use App\Models\OrderLog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $this->normalizePeriod($request->query('period', 'weekly'));
        $data = $this->buildReportData($period);

        return response()->json([
            'ok' => true,
            ...$data,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $period = $this->normalizePeriod($request->query('period', 'weekly'));
        $data = $this->buildReportData($period);
        $filename = "laporan-stok-sari-dharma-{$period}.csv";

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar rapi dibuka di Microsoft Excel
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Laporan Analisis Stok & Order — ' . $data['store_name']]);
            fputcsv($out, ['Periode', $data['period_label'] . ' (' . $data['range_label'] . ')']);
            fputcsv($out, ['Order Dikonfirmasi', $data['summary']['confirmed_orders']]);
            fputcsv($out, ['Omzet Terkonfirmasi (Rp)', $data['summary']['confirmed_revenue']]);
            fputcsv($out, ['Total Barang Masuk', $data['summary']['total_in']]);
            fputcsv($out, ['Total Barang Keluar', $data['summary']['total_out']]);
            fputcsv($out, []);

            fputcsv($out, [
                'Produk',
                'Kategori',
                'Satuan',
                'Stok Saat Ini',
                'Masuk (Periode)',
                'Keluar (Periode)',
                'Rata-rata Keluar/Hari',
                'ROP Saat Ini',
                'Saran ROP (3hr+2)',
                'Status Stok',
            ]);

            foreach ($data['product_analysis'] as $row) {
                fputcsv($out, [
                    $row['name'],
                    $row['category_name'],
                    $row['unit'],
                    $row['stock_qty'],
                    $row['qty_in'],
                    $row['qty_out'],
                    $row['avg_daily_out'],
                    $row['rop_limit'],
                    $row['suggested_rop'],
                    $row['needs_restock'] ? 'PERLU RESTOK' : 'AMAN',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function normalizePeriod(?string $period): string
    {
        return in_array($period, ['daily', 'weekly', 'monthly'], true) ? $period : 'weekly';
    }

    private function buildReportData(string $period): array
    {
        $days = $period === 'daily' ? 1 : ($period === 'monthly' ? 30 : 7);
        $start = Carbon::today()->subDays($days - 1)->startOfDay();
        $end = Carbon::now();

        $settings = StoreSetting::first();
        $storeName = $settings?->store_name ?? 'Sari Dharma';

        $confirmedOrders = OrderLog::where('status', 'confirmed')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $movements = StockMovement::whereBetween('created_at', [$start, $end])->get();

        $totalIn = (int) $movements->where('type', 'in')->sum('qty');
        $totalOut = (int) $movements->where('type', 'out')->sum('qty');

        // Tren harian
        $labels = [];
        $inSeries = [];
        $outSeries = [];
        $revenueSeries = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayStr = $day->toDateString();
            $labels[] = $day->format('d M');

            $dayMovements = $movements->filter(fn ($m) => $m->created_at?->toDateString() === $dayStr);
            $inSeries[] = (int) $dayMovements->where('type', 'in')->sum('qty');
            $outSeries[] = (int) $dayMovements->where('type', 'out')->sum('qty');

            $dayOrders = $confirmedOrders->filter(fn ($o) => $o->created_at?->toDateString() === $dayStr);
            $revenueSeries[] = (int) $dayOrders->sum('total_amount');
        }

        // Analisis per produk
        $products = Product::with('category')->get();
        $analysis = $products->map(function ($p) use ($movements, $days) {
            $pMovs = $movements->where('product_id', $p->id);
            $qtyIn = (int) $pMovs->where('type', 'in')->sum('qty');
            $qtyOut = (int) $pMovs->where('type', 'out')->sum('qty');
            $avgDaily = round($qtyOut / $days, 2);
            $suggestedRop = max(1, (int) ceil($avgDaily * 3) + 2);

            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_name' => $p->category?->name ?? 'Umum',
                'unit' => $p->unit,
                'stock_qty' => (int) $p->stock_qty,
                'rop_limit' => (int) $p->rop_limit,
                'qty_in' => $qtyIn,
                'qty_out' => $qtyOut,
                'avg_daily_out' => $avgDaily,
                'suggested_rop' => $suggestedRop,
                'needs_restock' => (int) $p->stock_qty <= (int) $p->rop_limit,
            ];
        })->sortByDesc('qty_out')->values();

        $periodLabel = $period === 'daily' ? 'Harian (Hari Ini)' : ($period === 'monthly' ? 'Bulanan (30 Hari)' : 'Mingguan (7 Hari)');

        return [
            'store_name' => $storeName,
            'period' => $period,
            'period_label' => $periodLabel,
            'range_label' => $start->format('d M Y') . ' – ' . $end->format('d M Y'),
            'summary' => [
                'confirmed_orders' => $confirmedOrders->count(),
                'confirmed_revenue' => (int) $confirmedOrders->sum('total_amount'),
                'total_in' => $totalIn,
                'total_out' => $totalOut,
            ],
            'trend' => [
                'labels' => $labels,
                'in_series' => $inSeries,
                'out_series' => $outSeries,
                'revenue_series' => $revenueSeries,
            ],
            'product_analysis' => $analysis,
        ];
    }
}
