<?php

namespace App\Http\Controllers;

use App\Models\MaterialArrival;
use App\Models\RawMaterial;
use App\Models\RackLocation;
use App\Models\StockImport;
use App\Models\StockExport;
use Illuminate\Http\Request;
use DB;

class MaterialArrivalController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialArrival::with(['rawMaterial', 'rackLocation']);

        // Filter & Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('document_number', 'like', "%{$request->search}%")
                  ->orWhere('supplier', 'like', "%{$request->search}%")
                  ->orWhereHas('rawMaterial', function($rm) use ($request) {
                      $rm->where('name', 'like', "%{$request->search}%")
                        ->orWhere('code', 'like', "%{$request->search}%");
                  });
            });
        }

        if ($request->type) {
            $query->where('material_type', $request->type);
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('arrival_date', [$request->start_date, $request->end_date]);
        }

        $arrivals = $query->latest()->paginate(10);
        $racks = RackLocation::all();
        $materials = RawMaterial::all();

        return view('material_arrivals.index', compact('arrivals', 'racks', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'arrival_date' => 'required|date',
            'document_number' => 'required|string',
            'material_type' => 'required|in:Import,Export',
            'material_code' => 'required|string',
            'material_name' => 'required|string',
            'qty_in' => 'required|numeric|min:0.01',
            'unit' => 'required|string',
            'batch_number' => 'required|string',
            'rack_id' => 'required|exists:rack_locations,id',
        ]);

        DB::beginTransaction();
        try {
            // 1. Check/Create Raw Material
            $material = RawMaterial::firstOrCreate(
                ['code' => $request->material_code],
                [
                    'name' => $request->material_name,
                    'type' => $request->material_type,
                    'unit' => $request->unit,
                    'barcode' => $request->material_code, // Default barcode
                    'min_stock' => 10, // Default min stock
                ]
            );

            // Generate full barcode for this arrival (Material Code + Batch)
            $fullBarcode = $request->material_code . '-' . $request->batch_number;

            // 2. Create Arrival Record
            $arrival = MaterialArrival::create([
                'arrival_date' => $request->arrival_date,
                'document_number' => $request->document_number,
                'raw_material_id' => $material->id,
                'material_type' => $request->material_type,
                'supplier' => $request->supplier,
                'qty' => $request->qty_in,
                'unit' => $request->unit,
                'batch_number' => $request->batch_number,
                'barcode_number' => $fullBarcode,
                'rack_location_id' => $request->rack_id,
                'description' => $request->description,
            ]);

            // 3. Update Stock
            if ($request->material_type === 'Import') {
                $stock = StockImport::firstOrNew(['raw_material_id' => $material->id]);
                $stock->qty += $request->qty_in;
                $stock->rack_location_id = $request->rack_id;
                $stock->status = $stock->qty > 10 ? 'Aman' : 'Menipis';
                $stock->save();
            } else {
                $stock = StockExport::firstOrNew(['raw_material_id' => $material->id]);
                $stock->qty += $request->qty_in;
                $stock->rack_location_id = $request->rack_id;
                $stock->status = $stock->qty > 10 ? 'Aman' : 'Menipis';
                $stock->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data kedatangan berhasil disimpan dan stok telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}
