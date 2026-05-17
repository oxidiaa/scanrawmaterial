<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RawMaterial;
use App\Models\RackLocation;
use App\Models\StockImport;
use App\Models\StockExport;
use App\Models\MaterialArrival;
use App\Models\MaterialUsage;
use App\Models\ClusteringResult;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 3 Users
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
        ]);
        User::create([
            'name' => 'Staff Warehouse',
            'username' => 'warehouse',
            'password' => Hash::make('warehouse123'),
            'role' => 'Warehouse Staff',
        ]);
        User::create([
            'name' => 'Supervisor PPIC',
            'username' => 'ppic',
            'password' => Hash::make('ppic123'),
            'role' => 'PPIC/Supervisor',
        ]);

        // 2. Create 5 Racks
        $racks = [
            ['rack_number' => 'RAK-A-01', 'warehouse_area' => 'Area Import', 'material_type' => 'Import', 'capacity' => 100],
            ['rack_number' => 'RAK-A-02', 'warehouse_area' => 'Area Import', 'material_type' => 'Import', 'capacity' => 100],
            ['rack_number' => 'RAK-B-01', 'warehouse_area' => 'Area Export', 'material_type' => 'Export', 'capacity' => 50],
            ['rack_number' => 'RAK-B-02', 'warehouse_area' => 'Area Export', 'material_type' => 'Export', 'capacity' => 50],
            ['rack_number' => 'RAK-GEN-01', 'warehouse_area' => 'Area General', 'material_type' => 'General', 'capacity' => 200],
        ];
        foreach ($racks as $r) {
            RackLocation::create($r);
        }

        // 3. Create 10 Raw Materials
        $materials = [
            ['code' => 'MAT-IMP-001', 'name' => 'Steel Plate 2mm', 'type' => 'Import', 'unit' => 'Pcs', 'supplier' => 'Nippon Steel', 'min_stock' => 50, 'barcode' => 'MAT-IMP-001'],
            ['code' => 'MAT-IMP-002', 'name' => 'Aluminum Coil', 'type' => 'Import', 'unit' => 'Roll', 'supplier' => 'Korea Alum', 'min_stock' => 20, 'barcode' => 'MAT-IMP-002'],
            ['code' => 'MAT-IMP-003', 'name' => 'Hydraulic Pump', 'type' => 'Import', 'unit' => 'Unit', 'supplier' => 'Bosch Rexroth', 'min_stock' => 10, 'barcode' => 'MAT-IMP-003'],
            ['code' => 'MAT-IMP-004', 'name' => 'Copper Wire 1.5mm', 'type' => 'Import', 'unit' => 'Meter', 'supplier' => 'Sumitomo', 'min_stock' => 500, 'barcode' => 'MAT-IMP-004'],
            ['code' => 'MAT-IMP-005', 'name' => 'Electronic Chip X1', 'type' => 'Import', 'unit' => 'Pcs', 'supplier' => 'TSMC', 'min_stock' => 1000, 'barcode' => 'MAT-IMP-005'],
            ['code' => 'MAT-EXP-001', 'name' => 'Finished Gear Box', 'type' => 'Export', 'unit' => 'Unit', 'supplier' => 'USA Client', 'min_stock' => 10, 'barcode' => 'MAT-EXP-001'],
            ['code' => 'MAT-EXP-002', 'name' => 'Precision Valve', 'type' => 'Export', 'unit' => 'Pcs', 'supplier' => 'Germany Co', 'min_stock' => 30, 'barcode' => 'MAT-EXP-002'],
            ['code' => 'MAT-EXP-003', 'name' => 'Custom Shaft 20mm', 'type' => 'Export', 'unit' => 'Pcs', 'supplier' => 'Japan Auto', 'min_stock' => 100, 'barcode' => 'MAT-EXP-003'],
            ['code' => 'MAT-EXP-004', 'name' => 'Assembly Module B', 'type' => 'Export', 'unit' => 'Set', 'supplier' => 'China Factory', 'min_stock' => 50, 'barcode' => 'MAT-EXP-004'],
            ['code' => 'MAT-EXP-005', 'name' => 'Industrial Sensor', 'type' => 'Export', 'unit' => 'Pcs', 'supplier' => 'Global Inc', 'min_stock' => 200, 'barcode' => 'MAT-EXP-005'],
        ];

        foreach ($materials as $m) {
            $material = RawMaterial::create($m);

            // 4. Create Initial Arrivals & Stock
            $qty = rand(100, 500);
            $rackId = $material->type == 'Import' ? rand(1, 2) : rand(3, 4);

            MaterialArrival::create([
                'arrival_date' => Carbon::now()->subDays(rand(1, 10)),
                'document_number' => 'ARRIVAL-' . rand(1000, 9999),
                'raw_material_id' => $material->id,
                'material_type' => $material->type,
                'supplier' => $material->supplier,
                'qty' => $qty,
                'unit' => $material->unit,
                'batch_number' => 'LOT-' . rand(100, 999),
                'barcode_number' => $material->code . '-LOT-1',
                'rack_location_id' => $rackId,
                'description' => 'Dummy arrival',
            ]);

            if ($material->type == 'Import') {
                StockImport::create([
                    'raw_material_id' => $material->id,
                    'qty' => $qty,
                    'rack_location_id' => $rackId,
                    'status' => 'Aman',
                ]);
            } else {
                StockExport::create([
                    'raw_material_id' => $material->id,
                    'qty' => $qty,
                    'rack_location_id' => $rackId,
                    'status' => 'Aman',
                ]);
            }

            // 5. Create some Usages
            for ($i = 0; $i < rand(2, 5); $i++) {
                $useQty = rand(5, 20);
                MaterialUsage::create([
                    'usage_date' => Carbon::now()->subDays(rand(0, 5)),
                    'raw_material_id' => $material->id,
                    'material_type' => $material->type,
                    'qty' => $useQty,
                    'unit' => $material->unit,
                    'production_line' => 'Line ' . chr(65 + rand(0, 3)),
                    'pic_name' => 'Staff ' . rand(1, 5),
                    'rack_location_id' => $rackId,
                    'description' => 'Dummy usage',
                ]);

                // Update stock qty
                if ($material->type == 'Import') {
                    $si = StockImport::where('raw_material_id', $material->id)->first();
                    $si->qty -= $useQty;
                    $si->save();
                } else {
                    $se = StockExport::where('raw_material_id', $material->id)->first();
                    $se->qty -= $useQty;
                    $se->save();
                }
            }
        }

        // 6. Create example clustering results
        $clats = RawMaterial::all();
        foreach ($clats as $index => $cm) {
            $cluster = ($index % 3) + 1; // Randomly assign 1, 2, 3
            $clusterName = $cluster == 1 ? 'Fast Moving' : ($cluster == 2 ? 'Medium Moving' : 'Slow Moving');
            ClusteringResult::create([
                'raw_material_id' => $cm->id,
                'total_usage' => rand(50, 500),
                'usage_frequency' => rand(5, 50),
                'average_monthly_usage' => rand(10, 100),
                'days_since_last_usage' => rand(0, 30),
                'cluster' => $cluster,
                'cluster_name' => $clusterName,
                'recommendation' => 'Dummy recommendation',
                'period_start' => Carbon::now()->subMonths(6),
                'period_end' => Carbon::now(),
            ]);
        }
    }
}
