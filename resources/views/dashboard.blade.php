<x-app-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center group hover:shadow-xl hover:shadow-indigo-500/5 transition-all">
            <div class="h-14 w-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em]">Total Material</h3>
                <p class="text-2xl font-black text-gray-900 mt-0.5 tracking-tight">{{ number_format($totalRawMaterials) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center group hover:shadow-xl hover:shadow-blue-500/5 transition-all">
            <div class="h-14 w-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em]">Import Stok</h3>
                <p class="text-2xl font-black text-gray-900 mt-0.5 tracking-tight">{{ number_format($totalStockImport) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center group hover:shadow-xl hover:shadow-emerald-500/5 transition-all">
            <div class="h-14 w-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em]">Masuk Hari Ini</h3>
                <p class="text-2xl font-black text-emerald-600 mt-0.5 tracking-tight">+{{ number_format($arrivalsToday) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center group hover:shadow-xl hover:shadow-rose-500/5 transition-all">
            <div class="h-14 w-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:bg-rose-600 group-hover:text-white transition-all shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em]">Keluar Hari Ini</h3>
                <p class="text-2xl font-black text-rose-600 mt-0.5 tracking-tight">-{{ number_format($usagesToday) }}</p>
            </div>
        </div>
    </div>

    <!-- Main Stats Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Usage Chart -->
        <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-gray-800 font-black uppercase tracking-tight text-lg italic">Activity Trend</h3>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Monthly usage volume analysis</p>
                </div>
                <div class="flex gap-2">
                    <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                    <span class="h-2 w-2 rounded-full bg-indigo-200"></span>
                </div>
            </div>
            <div class="h-[300px]">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Inventory Alerts -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
            <h3 class="text-gray-800 font-black uppercase tracking-tight text-lg italic mb-6">Stock Alerts</h3>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-amber-50 rounded-2xl p-4 text-center border border-amber-100">
                    <p class="text-2xl font-black text-amber-700">{{ $lowStockCount }}</p>
                    <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mt-1">Low Stock</p>
                </div>
                <div class="bg-rose-50 rounded-2xl p-4 text-center border border-rose-100">
                    <p class="text-2xl font-black text-rose-700">{{ $outOfStockCount }}</p>
                    <p class="text-[9px] font-black text-rose-600 uppercase tracking-widest mt-1">Out of Stock</p>
                </div>
            </div>
            <div class="space-y-3 overflow-y-auto max-h-[220px] custom-scrollbar pr-2">
                @forelse($lowStockList as $item)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 group hover:border-rose-200 transition-all">
                    <div>
                        <p class="text-[11px] font-black text-gray-800 uppercase tracking-tight">{{ $item['name'] }}</p>
                        <p class="text-[9px] text-gray-400 font-bold uppercase mt-0.5">{{ $item['code'] }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-black {{ $item['status'] === 'Habis' ? 'text-rose-600' : 'text-amber-600' }}">{{ number_format($item['qty']) }}</span>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Inventory Secure</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Top Materials Table -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Top Consumed Materials</h3>
                <span class="bg-indigo-600 text-white text-[9px] font-black px-2 py-1 rounded-lg uppercase">Highest Usage</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100 text-gray-500 font-black uppercase tracking-widest">
                            <th class="py-4 px-8">Material Identity</th>
                            <th class="py-4 px-8 text-center">Volume</th>
                            <th class="py-4 px-8 text-right">Activity</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($topUsed as $item)
                        <tr class="hover:bg-indigo-50/30 transition-colors">
                            <td class="py-4 px-8">
                                <div class="font-black text-gray-900 uppercase tracking-tight">{{ $item->rawMaterial->name }}</div>
                                <div class="text-[9px] text-gray-400 font-bold uppercase">{{ $item->rawMaterial->code }}</div>
                            </td>
                            <td class="py-4 px-8 text-center font-black text-gray-700">{{ number_format($item->total_qty) }} <span class="text-[10px] opacity-50">{{ $item->rawMaterial->unit }}</span></td>
                            <td class="py-4 px-8 text-right">
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[9px] font-black uppercase tracking-widest">Active</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Intelligence Chart -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8 flex flex-col items-center justify-center">
            <div class="w-full text-left mb-8">
                <h3 class="text-gray-800 font-black uppercase tracking-tight text-lg italic">AI Clustering Insights</h3>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">K-Means Movement Analysis</p>
            </div>
            <div class="relative h-[250px] w-full">
                <canvas id="clusterChart"></canvas>
            </div>
            <div class="mt-8 grid grid-cols-3 gap-8 w-full">
                <div class="text-center">
                    <p class="text-rose-600 font-black text-xl">{{ $clusteringStats->where('cluster', 1)->first()->total ?? 0 }}</p>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Fast</p>
                </div>
                <div class="text-center">
                    <p class="text-amber-500 font-black text-xl">{{ $clusteringStats->where('cluster', 2)->first()->total ?? 0 }}</p>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Medium</p>
                </div>
                <div class="text-center">
                    <p class="text-emerald-500 font-black text-xl">{{ $clusteringStats->where('cluster', 3)->first()->total ?? 0 }}</p>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Slow</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Line Chart
            const mCtx = document.getElementById('monthlyChart').getContext('2d');
            const mData = @json($monthlyUsages);
            new Chart(mCtx, {
                type: 'line',
                data: {
                    labels: mData.length ? mData.map(d => 'Mo ' + d.month) : ['No Data'],
                    datasets: [{
                        label: 'Usage Volume',
                        data: mData.length ? mData.map(d => d.total) : [0],
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.05)',
                        fill: true,
                        tension: 0.5,
                        borderWidth: 4,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { display: false }, border: { display: false }, ticks: { font: { size: 10, weight: '900' } } },
                        x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 10, weight: '900' } } }
                    }
                }
            });

            // Doughnut Chart
            const cCtx = document.getElementById('clusterChart').getContext('2d');
            const cData = @json($clusteringStats);
            const totals = [0, 0, 0];
            cData.forEach(d => totals[d.cluster - 1] = d.total);
            new Chart(cCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Fast', 'Medium', 'Slow'],
                    datasets: [{
                        data: totals,
                        backgroundColor: ['#e11d48', '#f59e0b', '#10b981'],
                        hoverOffset: 15,
                        borderWidth: 0,
                        borderRadius: 10,
                        spacing: 5
                    }]
                },
                options: {
                    cutout: '80%',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-app-layout>
