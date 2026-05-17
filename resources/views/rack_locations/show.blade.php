<x-app-layout>
    <x-slot name="header">
        Detail Isi Rak: {{ $rack->rack_number }}
    </x-slot>

    <div class="mb-6">
        <a href="{{ route('rack_locations.index') }}" class="text-indigo-600 font-bold flex items-center gap-2 hover:text-indigo-800 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Rak
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Rack Info Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="p-8 bg-indigo-600 text-white flex flex-col items-center text-center">
                    <h2 class="text-3xl font-black uppercase tracking-tighter">{{ $rack->rack_number }}</h2>
                    <p class="text-xs font-bold opacity-80 mt-1 uppercase tracking-widest">{{ $rack->warehouse_area }}</p>
                    <div class="mt-6 bg-white p-4 rounded-2xl shadow-lg">
                        {!! DNS1D::getBarcodeHTML($rack->rack_number, 'C128', 1.5, 45) !!}
                        <p class="text-[10px] font-black text-gray-400 mt-2 tracking-widest uppercase">{{ $rack->rack_number }}</p>
                    </div>
                </div>
                <div class="p-8 space-y-4">
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Tipe Rak</span>
                        <span class="text-sm font-black text-gray-800">{{ $rack->material_type }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Kapasitas</span>
                        <span class="text-sm font-black text-gray-800">{{ $rack->capacity ?? '∞' }} Unit</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-3">
                        <span class="text-xs font-bold text-gray-400 uppercase">Terpakai</span>
                        <span class="text-sm font-black text-indigo-600">{{ $importMaterials->count() + $exportMaterials->count() }} Item</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Materials List -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Import Materials in this rack -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-blue-50/30">
                    <h3 class="text-sm font-black text-blue-700 uppercase tracking-widest">Material Import di Rak Ini</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-400 font-black uppercase tracking-widest">
                            <tr>
                                <th class="py-4 px-6 border-b">Kode</th>
                                <th class="py-4 px-6 border-b">Nama Material</th>
                                <th class="py-4 px-6 border-b">Saldo Stok</th>
                                <th class="py-4 px-6 border-b text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($importMaterials as $st)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6 font-black text-gray-900 uppercase">{{ $st->rawMaterial->code }}</td>
                                    <td class="py-4 px-6 font-medium text-gray-600">{{ $st->rawMaterial->name }}</td>
                                    <td class="py-4 px-6 font-black text-sm text-gray-800">{{ number_format($st->qty, 2) }} {{ $st->rawMaterial->unit }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('stock_import.show', $st->id) }}" class="text-indigo-600 font-black hover:underline uppercase text-[10px] tracking-widest">Detail Stok</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-400 italic">Tidak ada material import di rak ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Export Materials in this rack -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-emerald-50/30">
                    <h3 class="text-sm font-black text-emerald-700 uppercase tracking-widest">Material Export di Rak Ini</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-400 font-black uppercase tracking-widest">
                            <tr>
                                <th class="py-4 px-6 border-b">Kode</th>
                                <th class="py-4 px-6 border-b">Nama Material</th>
                                <th class="py-4 px-6 border-b">Saldo Stok</th>
                                <th class="py-4 px-6 border-b text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($exportMaterials as $st)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6 font-black text-gray-900 uppercase">{{ $st->rawMaterial->code }}</td>
                                    <td class="py-4 px-6 font-medium text-gray-600">{{ $st->rawMaterial->name }}</td>
                                    <td class="py-4 px-6 font-black text-sm text-gray-800">{{ number_format($st->qty, 2) }} {{ $st->rawMaterial->unit }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('stock_export.show', $st->id) }}" class="text-indigo-600 font-black hover:underline uppercase text-[10px] tracking-widest">Detail Stok</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-400 italic">Tidak ada material export di rak ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
