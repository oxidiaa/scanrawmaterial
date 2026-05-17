<?php

namespace App\Http\Controllers;

use App\Models\StockExport;
use App\Models\RawMaterial;
use App\Models\RackLocation;
use Illuminate\Http\Request;

class StockExportController extends Controller
{
    public function index(Request $request)
    {
        $query = StockExport::with(['rawMaterial', 'rackLocation']);

        // Search
        if ($request->search) {
            $query->whereHas('rawMaterial', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('barcode', 'like', "%{$request->search}%");
            });
        }

        // Filters (For export, supplier might represent customer/destination)
        if ($request->customer) {
            $query->whereHas('rawMaterial', function($q) use ($request) {
                $q->where('supplier', $request->customer);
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
        $customers = RawMaterial::where('type', 'Export')->select('supplier')->distinct()->whereNotNull('supplier')->get();

        return view('stock_export.index', compact('stocks', 'racks', 'customers'));
    }

    public function show($id)
    {
        $stock = StockExport::with(['rawMaterial', 'rackLocation', 'rawMaterial.arrivals', 'rawMaterial.usages'])->findOrFail($id);
        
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

        return view('stock_export.show', compact('stock', 'history'));
    }
}
