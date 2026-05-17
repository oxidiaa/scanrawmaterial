<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\StockImport;
use App\Models\StockExport;
use App\Models\MaterialArrival;
use App\Models\MaterialUsage;
use App\Models\ClusteringResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. Card Summary Stats
        $totalRawMaterials = RawMaterial::count();
        $totalStockImport = StockImport::sum('qty');
        $totalStockExport = StockExport::sum('qty');
        $arrivalsToday = MaterialArrival::whereDate('arrival_date', $today)->sum('qty');
        $usagesToday = MaterialUsage::whereDate('usage_date', $today)->sum('qty');

        // Low stock & Out of stock counts
        $lowStockCount = StockImport::where('status', 'Menipis')->count() + StockExport::where('status', 'Menipis')->count();
        $outOfStockCount = StockImport::where('status', 'Habis')->count() + StockExport::where('status', 'Habis')->count();

        // 2. Charts Data
        // Monthly usages (Line Chart)
        $monthlyUsages = MaterialUsage::select(
            DB::raw('strftime("%m", usage_date) as month'),
            DB::raw('SUM(qty) as total')
        )->where('usage_date', '>=', now()->subMonths(6))
         ->groupBy('month')
         ->orderBy('month')
         ->get();

        // Clustering results (Doughnut)
        $clusteringStats = ClusteringResult::select('cluster', DB::raw('count(*) as total'))
            ->groupBy('cluster')
            ->get();

        // 3. Tables Data
        // Low Stock List
        $lowStockList = collect();
        $lowStockList = $lowStockList->concat(StockImport::with('rawMaterial')->where('status', 'Menipis')->orWhere('status', 'Habis')->get()->map(fn($item) => ['name' => $item->rawMaterial->name, 'code' => $item->rawMaterial->code, 'qty' => $item->qty, 'type' => 'Import', 'status' => $item->status]));
        $lowStockList = $lowStockList->concat(StockExport::with('rawMaterial')->where('status', 'Menipis')->orWhere('status', 'Habis')->get()->map(fn($item) => ['name' => $item->rawMaterial->name, 'code' => $item->rawMaterial->code, 'qty' => $item->qty, 'type' => 'Export', 'status' => $item->status]));

        // Top Used Materials
        $topUsed = MaterialUsage::select('raw_material_id', DB::raw('SUM(qty) as total_qty'))
            ->with('rawMaterial')
            ->groupBy('raw_material_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Recent Transactions
        $recentUsages = MaterialUsage::with('rawMaterial')->latest()->limit(5)->get();

        return view('dashboard', compact(
            'totalRawMaterials',
            'totalStockImport',
            'totalStockExport',
            'arrivalsToday',
            'usagesToday',
            'lowStockCount',
            'outOfStockCount',
            'monthlyUsages',
            'clusteringStats',
            'lowStockList',
            'topUsed',
            'recentUsages'
        ));
    }
}
