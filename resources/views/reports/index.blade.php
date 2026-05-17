<x-app-layout>
    <x-slot name="header">
        Laporan Pengeluaran Material
    </x-slot>

    <!-- Professional Filters -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 no-print">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Filter & Export Laporan</h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase flex items-center gap-2 hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print PDF
                </button>
                <button class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase flex items-center gap-2 hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Excel
                </button>
            </div>
        </div>

        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Periode Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Periode Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Jenis Material</label>
                <select name="type" class="w-full border-gray-200 rounded-xl text-sm">
                    <option value="">Semua Tipe</option>
                    <option value="Import" {{ request('type') == 'Import' ? 'selected' : '' }}>Import</option>
                    <option value="Export" {{ request('type') == 'Export' ? 'selected' : '' }}>Export</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Line / PIC / Material</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-800 hover:bg-black text-white font-black py-2.5 rounded-xl text-xs uppercase tracking-widest transition-all">Tampilkan</button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-4 rounded-2xl bg-indigo-50 text-indigo-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Transaksi</h3>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ number_format($totalTransactions) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-4 rounded-2xl bg-rose-50 text-rose-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Qty Keluar</h3>
                <p class="text-2xl font-black text-rose-600 mt-1">{{ number_format($totalQty, 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-4 rounded-2xl bg-amber-50 text-amber-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Top Material</h3>
                <p class="text-sm font-black text-gray-900 mt-1 truncate w-32">{{ $topMaterial['name'] ?? '-' }}</p>
                <p class="text-[10px] text-amber-600 font-bold uppercase">{{ number_format($topMaterial['total'] ?? 0, 2) }} Unit</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-4 rounded-2xl bg-emerald-50 text-emerald-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div class="ml-5">
                <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Top Production Line</h3>
                <p class="text-sm font-black text-gray-900 mt-1 truncate w-32">{{ $topLine['name'] ?? '-' }}</p>
                <p class="text-[10px] text-emerald-600 font-bold uppercase">{{ number_format($topLine['total'] ?? 0, 2) }} Qty</p>
            </div>
        </div>
    </div>

    <!-- Chart Row -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 no-print">
        <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest mb-6">Visualisasi Pemakaian Material</h3>
        <canvas id="usageChart" height="100"></canvas>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 bg-gray-50 border-b border-gray-100 text-center print-only">
            <h1 class="text-2xl font-black uppercase">Laporan Pengeluaran Raw Material</h1>
            <p class="text-xs font-bold text-gray-500 mt-1">Periode: {{ $startDate }} s/d {{ $endDate }}</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[10px] border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 font-black uppercase tracking-widest">
                        <th class="py-4 px-6 border-b">Tanggal</th>
                        <th class="py-4 px-6 border-b">Material</th>
                        <th class="py-4 px-6 border-b text-center">Tipe</th>
                        <th class="py-4 px-6 border-b">Qty Keluar</th>
                        <th class="py-4 px-6 border-b">Tujuan / Line</th>
                        <th class="py-4 px-6 border-b">PIC</th>
                        <th class="py-4 px-6 border-b">Lokasi Rak</th>
                        <th class="py-4 px-6 border-b">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($usages as $use)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-medium">{{ Carbon\Carbon::parse($use->usage_date)->format('d/m/Y') }}</td>
                            <td class="py-4 px-6">
                                <div class="font-black text-gray-900 uppercase">{{ $use->rawMaterial->code }}</div>
                                <div class="text-[9px] text-gray-500 font-bold uppercase truncate w-32">{{ $use->rawMaterial->name }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2 py-0.5 rounded-[4px] font-black uppercase tracking-tighter border
                                    {{ $use->type == 'Import' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-emerald-50 text-emerald-700 border-emerald-100' }}
                                ">{{ $use->type }}</span>
                            </td>
                            <td class="py-4 px-6 font-black text-rose-600 text-sm">
                                -{{ number_format($use->qty, 2) }} <span class="text-[9px] text-gray-400 font-bold uppercase">{{ $use->unit }}</span>
                            </td>
                            <td class="py-4 px-6 font-black text-gray-700">{{ $use->production_line }}</td>
                            <td class="py-4 px-6 text-gray-600 font-medium uppercase">{{ $use->pic }}</td>
                            <td class="py-4 px-6">
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md font-black tracking-tighter">{{ $use->rackLocation->rack_number ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6 text-gray-400 italic">{{ $use->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-20 text-center text-gray-400 italic font-bold">Data laporan tidak ditemukan untuk periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
            .bg-white { box-shadow: none !important; border: none !important; }
        }
        .print-only { display: none; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('usageChart').getContext('2d');
            const data = @json($chartData);
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: Object.keys(data).map(d => {
                        const date = new Date(d);
                        return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
                    }),
                    datasets: [{
                        label: 'Total Qty Keluar',
                        data: Object.values(data),
                        backgroundColor: '#4f46e5',
                        borderRadius: 8,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
</x-app-layout>
