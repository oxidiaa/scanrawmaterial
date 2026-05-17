<x-app-layout>
    <x-slot name="header">
        Intelligence Analysis
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter italic">AI Clustering <span class="text-indigo-600">Engine</span></h2>
            <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mt-1">Movement analysis using K-Means algorithm</p>
        </div>
        
        <form action="{{ route('clustering.run') }}" method="POST" class="bg-white p-2 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-2">
            @csrf
            <div class="flex items-center px-4 gap-3">
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <div class="flex items-center gap-2">
                    <input type="date" name="start_date" value="{{ date('Y-m-d', strtotime('-6 months')) }}" class="border-none bg-transparent text-[11px] font-black uppercase tracking-tight focus:ring-0 p-0">
                    <span class="text-gray-300 font-black">/</span>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="border-none bg-transparent text-[11px] font-black uppercase tracking-tight focus:ring-0 p-0">
                </div>
            </div>
            <button type="submit" class="bg-[#0f172a] hover:bg-indigo-600 text-white px-8 py-3 rounded-[1.5rem] font-black uppercase text-[10px] tracking-widest transition-all flex items-center gap-2 shadow-xl shadow-indigo-100">
                Run Analysis
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-8 bg-emerald-500 text-white p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-500/20 text-center">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-8 bg-rose-500 text-white p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-rose-500/20 text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Insights -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-10">
        <!-- Distribution Chart -->
        <div class="lg:col-span-1 bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 flex flex-col items-center">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-10">Cluster Distribution</h3>
            <div class="relative h-48 w-full">
                <canvas id="clusterDoughnut"></canvas>
            </div>
            <div class="mt-10 space-y-4 w-full">
                <div class="flex justify-between items-center">
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Fast Moving</span>
                    <span class="text-xs font-black text-rose-600">{{ $stats['fast'] }} Items</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Medium</span>
                    <span class="text-xs font-black text-amber-500">{{ $stats['medium'] }} Items</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Slow</span>
                    <span class="text-xs font-black text-emerald-500">{{ $stats['slow'] }} Items</span>
                </div>
            </div>
        </div>

        <!-- Strategy Cards -->
        <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#0f172a] rounded-[2.5rem] p-8 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-500/10 rounded-full blur-2xl group-hover:bg-rose-500/20 transition-all"></div>
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <span class="bg-rose-500 text-white text-[9px] font-black uppercase px-3 py-1 rounded-full">High Priority</span>
                        <h4 class="text-2xl font-black text-white mt-4 italic tracking-tight">Fast Moving</h4>
                    </div>
                    <div class="mt-8">
                        <p class="text-[10px] font-black text-rose-400 uppercase tracking-widest">Recommendation:</p>
                        <p class="text-xs text-slate-400 font-bold mt-2 leading-relaxed italic">"Tight daily monitoring and proactive replenishment."</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] border border-gray-100 p-8 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <span class="bg-amber-500 text-white text-[9px] font-black uppercase px-3 py-1 rounded-full">Standard</span>
                        <h4 class="text-2xl font-black text-gray-800 mt-4 italic tracking-tight">Medium</h4>
                    </div>
                    <div class="mt-8">
                        <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Recommendation:</p>
                        <p class="text-xs text-gray-400 font-bold mt-2 leading-relaxed italic">"Bi-weekly stock checks and balanced inventory levels."</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] border border-gray-100 p-8 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <span class="bg-emerald-500 text-white text-[9px] font-black uppercase px-3 py-1 rounded-full">Low Priority</span>
                        <h4 class="text-2xl font-black text-gray-800 mt-4 italic tracking-tight">Slow Moving</h4>
                    </div>
                    <div class="mt-8">
                        <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Recommendation:</p>
                        <p class="text-xs text-gray-400 font-bold mt-2 leading-relaxed italic">"Monthly evaluation to avoid dead-stock and aging."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-[10px] font-black text-gray-800 uppercase tracking-[0.3em]">Analytical Result Table</h3>
            <button onclick="window.print()" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:text-indigo-800 transition-colors">Export PDF Report</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-[10px] font-black uppercase tracking-widest">
                        <th class="py-5 px-8">Material Identity</th>
                        <th class="py-5 px-8 text-center">Usage Vol.</th>
                        <th class="py-5 px-8 text-center">Freq.</th>
                        <th class="py-5 px-8 text-center">Monthly Avg</th>
                        <th class="py-5 px-8 text-center">Last Used</th>
                        <th class="py-5 px-8 text-center">Category</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($results as $res)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="py-5 px-8">
                                <div class="font-black text-gray-900 uppercase tracking-tight text-xs">{{ $res->rawMaterial->code }}</div>
                                <div class="text-[9px] text-gray-400 font-bold uppercase truncate max-w-[150px]">{{ $res->rawMaterial->name }}</div>
                            </td>
                            <td class="py-5 px-8 text-center font-black text-gray-700 text-xs">{{ number_format($res->total_usage) }}</td>
                            <td class="py-5 px-8 text-center font-bold text-indigo-600 text-xs">{{ $res->usage_frequency }}x</td>
                            <td class="py-5 px-8 text-center font-medium text-gray-400 text-[11px]">{{ number_format($res->average_monthly_usage, 1) }}</td>
                            <td class="py-5 px-8 text-center">
                                <span class="font-black text-[11px] {{ $res->days_since_last_usage > 90 ? 'text-rose-600' : 'text-gray-900' }}">
                                    {{ $res->days_since_last_usage }}d
                                </span>
                            </td>
                            <td class="py-5 px-8 text-center">
                                <span class="inline-block px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm
                                    {{ $res->cluster == 1 ? 'bg-rose-600 text-white' : '' }}
                                    {{ $res->cluster == 2 ? 'bg-amber-500 text-white' : '' }}
                                    {{ $res->cluster == 3 ? 'bg-emerald-500 text-white' : '' }}
                                ">
                                    {{ $res->cluster == 1 ? 'Fast' : ($res->cluster == 2 ? 'Medium' : 'Slow') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                    <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">No Analysis Data Found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('clusterDoughnut').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Fast', 'Medium', 'Slow'],
                    datasets: [{
                        data: [{{ $stats['fast'] }}, {{ $stats['medium'] }}, {{ $stats['slow'] }}],
                        backgroundColor: ['#f43f5e', '#f59e0b', '#10b981'],
                        borderWidth: 0,
                        borderRadius: 10,
                        spacing: 5,
                        hoverOffset: 15
                    }]
                },
                options: {
                    cutout: '80%',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
</x-app-layout>
