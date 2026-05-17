<?php

namespace App\Http\Controllers;

use App\Models\RackLocation;
use App\Models\StockImport;
use App\Models\StockExport;
use Illuminate\Http\Request;
use DB;

class RackLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = RackLocation::query();

        // Search
        if ($request->search) {
            $query->where('rack_number', 'like', "%{$request->search}%");
        }

        // Filters
        if ($request->area) {
            $query->where('warehouse_area', $request->area);
        }

        if ($request->type) {
            $query->where('material_type', $request->type);
        }

        $racks = $query->latest()->paginate(10);
        $areas = RackLocation::select('warehouse_area')->distinct()->get();

        // Calculate material count for each rack
        foreach ($racks as $rack) {
            $importCount = StockImport::where('rack_location_id', $rack->id)->where('qty', '>', 0)->count();
            $exportCount = StockExport::where('rack_location_id', $rack->id)->where('qty', '>', 0)->count();
            $rack->material_count = $importCount + $exportCount;
        }

        return view('rack_locations.index', compact('racks', 'areas'));
    }

    public function create()
    {
        return view('rack_locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rack_number' => 'required|unique:rack_locations',
            'warehouse_area' => 'required',
            'material_type' => 'required',
            'capacity' => 'nullable|numeric',
        ]);

        RackLocation::create([
            'rack_number' => $request->rack_number,
            'warehouse_area' => $request->warehouse_area,
            'material_type' => $request->material_type,
            'capacity' => $request->capacity,
            'barcode_rack' => $request->rack_number, // Default same as rack number
            'description' => $request->description,
        ]);

        return redirect()->route('rack_locations.index')->with('success', 'Lokasi rak berhasil ditambahkan.');
    }

    public function edit(RackLocation $rack_location)
    {
        return view('rack_locations.edit', compact('rack_location'));
    }

    public function update(Request $request, RackLocation $rack_location)
    {
        $request->validate([
            'rack_number' => 'required|unique:rack_locations,rack_number,' . $rack_location->id,
            'warehouse_area' => 'required',
            'material_type' => 'required',
            'capacity' => 'nullable|numeric',
        ]);

        $rack_location->update($request->all());

        return redirect()->route('rack_locations.index')->with('success', 'Data rak berhasil diperbarui.');
    }

    public function show($id)
    {
        $rack = RackLocation::findOrFail($id);
        
        // Get materials in this rack
        $importMaterials = StockImport::with('rawMaterial')->where('rack_location_id', $rack->id)->where('qty', '>', 0)->get();
        $exportMaterials = StockExport::with('rawMaterial')->where('rack_location_id', $rack->id)->where('qty', '>', 0)->get();
        
        return view('rack_locations.show', compact('rack', 'importMaterials', 'exportMaterials'));
    }

    public function destroy(RackLocation $rack_location)
    {
        // Check if rack is empty
        $hasImport = StockImport::where('rack_location_id', $rack_location->id)->where('qty', '>', 0)->exists();
        $hasExport = StockExport::where('rack_location_id', $rack_location->id)->where('qty', '>', 0)->exists();

        if ($hasImport || $hasExport) {
            return back()->with('error', 'Rak tidak dapat dihapus karena masih terdapat material di dalamnya.');
        }

        $rack_location->delete();
        return redirect()->route('rack_locations.index')->with('success', 'Lokasi rak berhasil dihapus.');
    }
}
