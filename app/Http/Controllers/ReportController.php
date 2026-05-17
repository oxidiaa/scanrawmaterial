<?php

namespace App\Http\Controllers;

use App\Models\MaterialUsage;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialUsage::with(['rawMaterial', 'rackLocation']);

        // Default to current month if no dates provided
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        $query->whereBetween('usage_date', [$startDate, $endDate]);

        if ($request->type) {
            $query->where('material_type', $request->type);
        }

        if ($request->search) {
            $query->whereHas('rawMaterial', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        if ($request->line) {
            $query->where('production_line', 'like', "%{$request->line}%");
        }

        if ($request->pic) {
            $query->where('pic_name', 'like', "%{$request->pic}%");
        }

        $usages = $query->latest('usage_date')->get();

        // 1. Summary Statistics
        $totalTransactions = $usages->count();
        $totalQty = $usages->sum('qty');
        
        $topMaterial = $usages->groupBy('raw_material_id')
            ->map(fn($g) => ['name' => $g->first()->rawMaterial->name, 'total' => $g->sum('qty')])
            ->sortByDesc('total')->first();

        $topLine = $usages->groupBy('production_line')
            ->map(fn($g) => ['name' => $g->first()->production_line, 'total' => $g->sum('qty')])
            ->sortByDesc('total')->first();

        // 2. Chart Data (Daily usage in period)
        $chartData = $usages->groupBy('usage_date')
            ->map(fn($g) => $g->sum('qty'))
            ->sortKeys();

        return view('reports.index', compact(
            'usages', 
            'totalTransactions', 
            'totalQty', 
            'topMaterial', 
            'topLine',
            'chartData',
            'startDate',
            'endDate'
        ));
    }
}
