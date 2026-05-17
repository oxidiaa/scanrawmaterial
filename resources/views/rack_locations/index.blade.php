<x-app-layout>
    <x-slot name="header">
        Master Data Nomor Rak
    </x-slot>

    <!-- Page Actions & Stats -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Manajemen Lokasi Rak</h2>
            <p class="text-gray-500 text-xs font-medium">Kelola dan pantau kapasitas penyimpanan gudang.</p>
        </div>
        <a href="{{ route('rack_locations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2 transition-all font-black uppercase text-xs tracking-widest shadow-lg shadow-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Rak Baru
        </a>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <form action="{{ route('rack_locations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Cari Nomor Rak</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="RAK-001..." class="w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Filter Area</label>
                <select name="area" class="w-full border-gray-200 rounded-xl text-sm">
                    <option value="">Semua Area</option>
                    @foreach($areas as $a)
                        <option value="{{ $a->warehouse_area }}" {{ request('area') == $a->warehouse_area ? 'selected' : '' }}>{{ $a->warehouse_area }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Jenis Material</label>
                <select name="type" class="w-full border-gray-200 rounded-xl text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="Import" {{ request('type') == 'Import' ? 'selected' : '' }}>Import</option>
                    <option value="Export" {{ request('type') == 'Export' ? 'selected' : '' }}>Export</option>
                    <option value="General" {{ request('type') == 'General' ? 'selected' : '' }}>General</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-800 hover:bg-black text-white font-black py-2.5 rounded-xl text-xs uppercase tracking-widest transition-all">Filter Data</button>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-r-lg text-sm font-bold shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-r-lg text-sm font-bold shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Rack Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 font-black uppercase tracking-widest">
                        <th class="py-5 px-6 border-b">Nomor Rak</th>
                        <th class="py-5 px-6 border-b">Area Gudang</th>
                        <th class="py-5 px-6 border-b text-center">Jenis</th>
                        <th class="py-5 px-6 border-b text-center">Kapasitas</th>
                        <th class="py-5 px-6 border-b text-center">Isi Material</th>
                        <th class="py-5 px-6 border-b text-center">Barcode Rak</th>
                        <th class="py-5 px-6 border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($racks as $rack)
                        <tr class="hover:bg-indigo-50/30 transition-colors group">
                            <td class="py-5 px-6">
                                <div class="text-base font-black text-indigo-600 uppercase">{{ $rack->rack_number }}</div>
                            </td>
                            <td class="py-5 px-6 font-bold text-gray-700">{{ $rack->warehouse_area }}</td>
                            <td class="py-5 px-6 text-center">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tighter border
                                    {{ $rack->material_type == 'Import' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                    {{ $rack->material_type == 'Export' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                    {{ $rack->material_type == 'General' ? 'bg-gray-50 text-gray-700 border-gray-200' : '' }}
                                ">
                                    {{ $rack->material_type }}
                                </span>
                            </td>
                            <td class="py-5 px-6 text-center font-bold text-gray-500">{{ $rack->capacity ?? '∞' }}</td>
                            <td class="py-5 px-6 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-sm font-black {{ $rack->material_count > 0 ? 'text-indigo-600' : 'text-gray-300' }}">
                                        {{ $rack->material_count }}
                                    </span>
                                    <span class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Items</span>
                                </div>
                            </td>
                            <td class="py-5 px-6 text-center">
                                <div class="inline-flex flex-col items-center group-hover:scale-110 transition-transform cursor-pointer" onclick="window.print()">
                                    {!! DNS1D::getBarcodeHTML($rack->rack_number, 'C128', 1, 30) !!}
                                    <span class="text-[9px] font-black mt-1 text-gray-400 tracking-widest">{{ $rack->rack_number }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('rack_locations.show', $rack->id) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm border border-indigo-100" title="Lihat Isi Rak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('rack_locations.edit', $rack->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-600 hover:text-white transition-all shadow-sm border border-amber-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('rack_locations.destroy', $rack->id) }}" method="POST" onsubmit="return confirm('Hapus rak ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all shadow-sm border border-rose-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-20 text-center text-gray-400 italic font-medium">Data rak tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">
            {{ $racks->links() }}
        </div>
    </div>
</x-app-layout>
