<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\MaterialUsage;
use App\Models\ClusteringResult;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;

class ClusteringController extends Controller
{
    public function index()
    {
        $results = ClusteringResult::with('rawMaterial')->latest()->get();
        
        $stats = [
            'fast' => $results->where('cluster', 1)->count(),
            'medium' => $results->where('cluster', 2)->count(),
            'slow' => $results->where('cluster', 3)->count(),
        ];

        return view('clustering.index', compact('results', 'stats'));
    }

    public function run(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->subMonths(6)->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->format('Y-m-d');

        // 1. Fetch Materials and Aggregate Usage Data
        $materials = RawMaterial::all();
        $data = [];

        foreach ($materials as $m) {
            $usages = MaterialUsage::where('raw_material_id', $m->id)
                ->whereBetween('usage_date', [$startDate, $endDate])
                ->get();

            if ($usages->isEmpty()) {
                $totalUsage = 0;
                $frequency = 0;
                $avgMonthly = 0;
                $daysSinceLast = 999;
            } else {
                $totalUsage = $usages->sum('qty');
                $frequency = $usages->count();
                $avgMonthly = $totalUsage / 6;
                $lastDate = Carbon::parse($usages->max('usage_date'));
                $daysSinceLast = $lastDate->diffInDays(Carbon::now());
            }

            $data[$m->id] = [
                'total_usage' => $totalUsage,
                'frequency' => $frequency,
                'avg_monthly' => $avgMonthly,
                'days_since_last' => $daysSinceLast
            ];
        }

        if (count($data) < 3) {
            return back()->with('error', 'Minimal harus ada 3 material untuk menjalankan analisis.');
        }

        // 2. Simple K-Means Algorithm
        $clusters = $this->kMeans($data, 3);

        // 3. Save Results
        DB::beginTransaction();
        try {
            ClusteringResult::truncate();

            foreach ($clusters as $clusterId => $materialIds) {
                foreach ($materialIds as $mId) {
                    $item = $data[$mId];
                    ClusteringResult::create([
                        'raw_material_id' => $mId,
                        'total_usage' => $item['total_usage'],
                        'usage_frequency' => $item['frequency'],
                        'average_monthly_usage' => $item['avg_monthly'],
                        'days_since_last_usage' => $item['days_since_last'],
                        'cluster' => $clusterId + 1,
                        'period_start' => $startDate,
                        'period_end' => $endDate
                    ]);
                }
            }

            $this->normalizeClusterLabels();

            DB::commit();
            return redirect()->route('clustering.index')->with('success', 'Analisis K-Means Clustering berhasil dijalankan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menjalankan clustering: ' . $e->getMessage());
        }
    }

    private function kMeans($data, $k)
    {
        $centroids = [];
        $materialIds = array_keys($data);
        
        // Smarter initialization: pick distinct data points if possible
        $uniqueValues = collect($data)->unique('total_usage')->values();
        if ($uniqueValues->count() >= $k) {
            for ($i = 0; $i < $k; $i++) {
                $centroids[] = $uniqueValues[$i];
            }
        } else {
            $randomKeys = array_rand($materialIds, min($k, count($materialIds)));
            foreach ((array)$randomKeys as $key) {
                $centroids[] = $data[$materialIds[$key]];
            }
            // Fill remaining centroids if needed
            while (count($centroids) < $k) {
                $centroids[] = $data[$materialIds[0]];
            }
        }

        $maxIterations = 50;
        $clusters = array_fill(0, $k, []);

        for ($i = 0; $i < $maxIterations; $i++) {
            $newClusters = array_fill(0, $k, []);
            foreach ($data as $mId => $features) {
                $closestCentroid = 0;
                $minDist = INF;
                foreach ($centroids as $idx => $c) {
                    $dist = sqrt(
                        pow($features['total_usage'] - $c['total_usage'], 2) +
                        pow($features['frequency'] - $c['frequency'], 2) +
                        pow($features['avg_monthly'] - $c['avg_monthly'], 2) +
                        pow($features['days_since_last'] - $c['days_since_last'], 2)
                    );
                    if ($dist < $minDist) {
                        $minDist = $dist;
                        $closestCentroid = $idx;
                    }
                }
                $newClusters[$closestCentroid][] = $mId;
            }
            if ($newClusters === $clusters) break;
            $clusters = $newClusters;

            foreach ($clusters as $idx => $mIds) {
                if (empty($mIds)) continue;
                $sums = ['total_usage' => 0, 'frequency' => 0, 'avg_monthly' => 0, 'days_since_last' => 0];
                foreach ($mIds as $id) {
                    foreach ($sums as $key => $val) {
                        $sums[$key] += $data[$id][$key];
                    }
                }
                $count = count($mIds);
                foreach ($sums as $key => $val) {
                    $centroids[$idx][$key] = $val / $count;
                }
            }
        }
        return $clusters;
    }

    private function normalizeClusterLabels()
    {
        $clusters = ClusteringResult::select('cluster', DB::raw('avg(total_usage) as avg_usage'))
            ->groupBy('cluster')
            ->orderByDesc('avg_usage')
            ->get();

        $labels = [
            1 => ['name' => 'Fast Moving', 'rec' => 'Prioritaskan monitoring stok dan request material.'],
            2 => ['name' => 'Medium Moving', 'rec' => 'Monitoring normal berkala.'],
            3 => ['name' => 'Slow Moving', 'rec' => 'Evaluasi agar tidak terjadi overstock atau dead stock.']
        ];

        foreach ($clusters as $index => $c) {
            $targetCluster = $index + 1;
            ClusteringResult::where('cluster', $c->cluster)->update([
                'cluster' => $targetCluster + 10, // Offset
                'cluster_name' => $labels[$targetCluster]['name'],
                'recommendation' => $labels[$targetCluster]['rec']
            ]);
        }

        ClusteringResult::where('cluster', '>', 10)->decrement('cluster', 10);
    }
}
