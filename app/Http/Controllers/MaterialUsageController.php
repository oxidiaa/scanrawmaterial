<?php

namespace App\Http\Controllers;

use App\Models\MaterialUsage;
use App\Models\RawMaterial;
use App\Models\StockImport;
use App\Models\StockExport;
use Illuminate\Http\Request;
use DB;

class MaterialUsageController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialUsage::with('rawMaterial');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('production_line', 'like', "%{$request->search}%")
                  ->orWhere('pic_name', 'like', "%{$request->search}%")
                  ->orWhereHas('rawMaterial', function($rm) use ($request) {
                      $rm->where('name', 'like', "%{$request->search}%")
                        ->orWhere('code', 'like', "%{$request->search}%");
                  });
            });
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('usage_date', [$request->start_date, $request->end_date]);
        }

        $usages = $query->latest()->paginate(10);
        return view('material_usages.index', compact('usages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usage_date' => 'required|date',
            'barcode' => 'required|string',
            'qty_out' => 'required|numeric|min:0.01',
            'pic' => 'required|string',
            'production_line' => 'required|string',
        ]);

        // Find material
        $material = RawMaterial::where('barcode', $request->barcode)
            ->orWhere('code', $request->barcode)
            ->first();

        if (!$material) {
            return back()->with('error', 'Material tidak ditemukan. Periksa kembali barcode/kode.')->withInput();
        }

        DB::beginTransaction();
        try {
            // Check Stock
            $stock = null;
            if ($material->type === 'Import') {
                $stock = StockImport::where('raw_material_id', $material->id)->first();
            } else {
                $stock = StockExport::where('raw_material_id', $material->id)->first();
            }

            if (!$stock || $stock->qty < $request->qty_out) {
                return back()->with('error', 'Stok tidak mencukupi! Sisa stok saat ini: ' . ($stock ? $stock->qty : 0))->withInput();
            }

            // 1. Create Usage Record
            MaterialUsage::create([
                'usage_date' => $request->usage_date,
                'raw_material_id' => $material->id,
                'material_type' => $material->type,
                'qty' => $request->qty_out,
                'unit' => $material->unit,
                'production_line' => $request->production_line,
                'pic_name' => $request->pic,
                'rack_location_id' => $stock->rack_location_id,
                'description' => $request->description,
            ]);

            // 2. Subtract Stock
            $stock->qty -= $request->qty_out;
            
            // Update status based on min_stock
            if ($stock->qty <= 0) {
                $stock->status = 'Habis';
                $stock->qty = 0;
            } elseif ($stock->qty < ($material->min_stock ?? 10)) {
                $stock->status = 'Menipis';
            } else {
                $stock->status = 'Aman';
            }
            $stock->save();

            DB::commit();
            return redirect()->route('material_usages.index')->with('success', 'Pengeluaran material berhasil dicatat dan stok diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses: ' . $e->getMessage())->withInput();
        }
    }

    // API to get material info by barcode
    public function getMaterialInfo(Request $request)
    {
        $barcode = $request->barcode;
        $material = RawMaterial::where('barcode', $barcode)
            ->orWhere('code', $barcode)
            ->first();

        if (!$material) {
            return response()->json(['success' => false, 'message' => 'Material not found']);
        }

        $stock = null;
        if ($material->type === 'Import') {
            $stock = StockImport::with('rackLocation')->where('raw_material_id', $material->id)->first();
        } else {
            $stock = StockExport::with('rackLocation')->where('raw_material_id', $material->id)->first();
        }

        return response()->json([
            'success' => true,
            'name' => $material->name,
            'code' => $material->code,
            'type' => $material->type,
            'unit' => $material->unit,
            'stock_qty' => $stock ? $stock->qty : 0,
            'rack' => $stock && $stock->rackLocation ? $stock->rackLocation->rack_number : '-',
            'min_stock' => $material->min_stock
        ]);
    }
}
