<x-app-layout>
    <x-slot name="header">
        Detail Stok & Riwayat: {{ $stock->rawMaterial->name }}
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('stock_import.index') }}" class="text-indigo-600 font-bold flex items-center gap-2 hover:text-indigo-800 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Stok
        </a>
        <div class="flex gap-3">
            <span class="px-4 py-2 rounded-xl text-xs font-black uppercase border {{ $stock->status == 'Aman' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($stock->status == 'Menipis' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200') }}">
                Status: {{ $stock->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Material Info Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col items-center text-center">
                    <div class="mb-4">
                        {!! DNS1D::getBarcodeHTML($stock->rawMaterial->barcode, 'C128', 1.5, 50) !!}
                        <p class="text-[10px] font-black text-gray-400 mt-2 tracking-[0.5em]">{{ $stock->rawMaterial->barcode }}</p>
                    </div>
                    <h2 class="text-xl font-black text-gray-900 uppercase tracking-tight">{{ $stock->rawMaterial->name }}</h2>
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg text-xs font-black mt-2">{{ $stock->rawMaterial->code }}</span>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Supplier</span>
                        <span class="text-sm font-black text-gray-800">{{ $stock->rawMaterial->supplier ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Lokasi Rak</span>
                        <span class="text-sm font-black text-indigo-600">{{ $stock->rackLocation->rack_number ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Saldo Stok</span>
                        <span class="text-lg font-black text-gray-900">{{ number_format($stock->qty, 2) }} {{ $stock->rawMaterial->unit }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Min. Stok</span>
                        <span class="text-sm font-black text-rose-500">{{ number_format($stock->rawMaterial->min_stock ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-100">
                <h3 class="text-xs font-black uppercase tracking-widest opacity-80">Frekuensi Pemakaian</h3>
                <p class="text-4xl font-black mt-2">{{ $stock->rawMaterial->usages->count() }} <span class="text-lg opacity-60">Kali</span></p>
                <div class="mt-6 pt-6 border-t border-white/20">
                    <p class="text-xs opacity-80">Rata-rata pengeluaran per bulan:</p>
                    <p class="text-xl font-bold">{{ number_format($stock->rawMaterial->usages->sum('qty') / 6, 2) }} {{ $stock->rawMaterial->unit }}</p>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Riwayat Kartu Stok (Mutasi)</h3>
                    <div class="flex gap-2">
                        <span class="flex items-center gap-1 text-[10px] font-bold text-emerald-600">● IN</span>
                        <span class="flex items-center gap-1 text-[10px] font-bold text-rose-600">● OUT</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-gray-50 text-gray-400 font-black uppercase tracking-widest">
                            <tr>
                                <th class="py-4 px-6 border-b">Tanggal</th>
                                <th class="py-4 px-6 border-b">Mutasi</th>
                                <th class="py-4 px-6 border-b text-center">Qty</th>
                                <th class="py-4 px-6 border-b">Referensi / Dokumen</th>
                                <th class="py-4 px-6 border-b">PIC / Supplier</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($history as $h)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6 text-gray-500 font-medium">{{ Carbon\Carbon::parse($h['date'])->format('d M Y') }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-2 py-1 rounded-lg font-black text-[9px] border {{ $h['type'] == 'IN' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100' }}">
                                            {{ $h['type'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center font-black text-sm {{ $h['color'] }}">
                                        {{ $h['type'] == 'IN' ? '+' : '-' }}{{ number_format($h['qty'], 2) }}
                                    </td>
                                    <td class="py-4 px-6 font-bold text-gray-700">{{ $h['doc'] }}</td>
                                    <td class="py-4 px-6 text-gray-500">{{ $h['ref'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center text-gray-400 italic">Belum ada riwayat mutasi untuk material ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
