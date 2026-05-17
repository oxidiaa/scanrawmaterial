<?php

namespace App\Http\Controllers;

use App\Models\StockImport;
use App\Models\RawMaterial;
use App\Models\RackLocation;
use Illuminate\Http\Request;

class StockImportController extends Controller
{
    public function index(Request $request)
    {
        $query = StockImport::with(['rawMaterial', 'rackLocation']);

        // Search
        if ($request->search) {
            $query->whereHas('rawMaterial', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('barcode', 'like', "%{$request->search}%");
            });
        }

        // Filters
        if ($request->supplier) {
            $query->whereHas('rawMaterial', function($q) use ($request) {
                $q->where('supplier', $request->supplier);
            });
        }

        if ($request->rack_id) {
            $query->where('rack_location_id', $request->rack_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $stocks = $query->latest()->paginate(15);
        $racks = RackLocation::all();
        $suppliers = RawMaterial::where('type', 'Import')->select('supplier')->distinct()->whereNotNull('supplier')->get();

        return view('stock_import.index', compact('stocks', 'racks', 'suppliers'));
    }

    public function show($id)
    {
        $stock = StockImport::with(['rawMaterial', 'rackLocation', 'rawMaterial.arrivals', 'rawMaterial.usages'])->findOrFail($id);
        
        // Merge and sort arrivals and usages for history
        $history = collect();
        foreach($stock->rawMaterial->arrivals as $arr) {
            $history->push([
                'date' => $arr->arrival_date,
                'type' => 'IN',
                'qty' => $arr->qty,
                'doc' => $arr->document_number,
                'ref' => $arr->supplier,
                'color' => 'text-emerald-600'
            ]);
        }
        foreach($stock->rawMaterial->usages as $use) {
            $history->push([
                'date' => $use->usage_date,
                'type' => 'OUT',
                'qty' => $use->qty,
                'doc' => $use->production_line,
                'ref' => $use->pic,
                'color' => 'text-rose-600'
            ]);
        }
        $history = $history->sortByDesc('date');

        return view('stock_import.show', compact('stock', 'history'));
    }
}
