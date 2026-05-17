<x-app-layout>
    <x-slot name="header">
        Tambah Lokasi Rak Baru
    </x-slot>

    <div class="max-w-xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('rack_locations.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rak</label>
                    <input type="text" name="rack_number" required placeholder="Contoh: RAK-001" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('rack_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area Gudang</label>
                    <input type="text" name="warehouse_area" required placeholder="Contoh: Area A, Lantai 1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Material</label>
                    <select name="material_type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Import">Import</option>
                        <option value="Export">Export</option>
                        <option value="General">General</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (Max Qty)</label>
                    <input type="number" name="capacity" placeholder="Opsional" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="notes" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('rack_locations.index') }}" class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">Batal</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold transition-colors">Simpan Rak</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
