<x-app-layout>
    <x-slot name="header">
        Kedatangan Raw Material
    </x-slot>

    <!-- Form Section -->
    <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-50 bg-gray-50 flex justify-between items-center">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Input Kedatangan Baru</h3>
            <button onclick="openScanner()" class="bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg text-xs font-black uppercase flex items-center gap-2 hover:bg-indigo-200 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Scan Barcode
            </button>
        </div>

        @if(session('success'))
            <div class="m-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-r-lg text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="m-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-r-lg text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('material_arrivals.store') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Tanggal Kedatangan</label>
                    <input type="date" name="arrival_date" value="{{ date('Y-m-d') }}" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nomor Dokumen</label>
                    <input type="text" name="document_number" required placeholder="Contoh: INV/2026/001" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Jenis Material</label>
                    <select name="material_type" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                        <option value="Import">Import</option>
                        <option value="Export">Export</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Kode Material</label>
                    <input type="text" name="material_code" id="material_code" required placeholder="Contoh: MAT-123" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-black uppercase">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nama Material</label>
                    <input type="text" name="material_name" required placeholder="Nama lengkap material" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Supplier</label>
                    <input type="text" name="supplier" placeholder="Nama PT/Vendor" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Qty Masuk</label>
                        <input type="number" step="0.01" name="qty_in" required placeholder="0.00" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-black text-indigo-600">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Satuan</label>
                        <input type="text" name="unit" required placeholder="Kg, Pcs, Roll" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nomor Batch / Lot</label>
                    <input type="text" name="batch_number" id="batch_number" required placeholder="LOT-99-X" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Lokasi Rak</label>
                    <select name="rack_id" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                        @foreach($racks as $rack)
                            <option value="{{ $rack->id }}">{{ $rack->rack_number }} ({{ $rack->warehouse_area }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Keterangan</label>
                    <input type="text" name="description" placeholder="Catatan tambahan..." class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 rounded-xl transition-all uppercase tracking-widest text-xs shadow-lg shadow-indigo-100">
                        Simpan Kedatangan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Filter & Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-50 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Riwayat Kedatangan</h3>
            
            <form action="{{ route('material_arrivals.index') }}" method="GET" class="flex flex-wrap gap-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="border-gray-200 rounded-lg text-xs">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="border-gray-200 rounded-lg text-xs">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari material/supplier/dokumen..." class="border-gray-200 rounded-lg text-xs w-48">
                <button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded-lg text-xs font-bold uppercase hover:bg-black transition-all">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-400 font-black uppercase tracking-widest">
                    <tr>
                        <th class="py-4 px-6 border-b">Tanggal</th>
                        <th class="py-4 px-6 border-b">Dokumen</th>
                        <th class="py-4 px-6 border-b">Material</th>
                        <th class="py-4 px-6 border-b text-center">Tipe</th>
                        <th class="py-4 px-6 border-b">Qty Masuk</th>
                        <th class="py-4 px-6 border-b">Supplier</th>
                        <th class="py-4 px-6 border-b text-right">Barcode</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($arrivals as $arr)
                        <tr class="hover:bg-indigo-50/30 transition-colors">
                            <td class="py-4 px-6 font-medium">{{ $arr->arrival_date }}</td>
                            <td class="py-4 px-6 font-bold text-indigo-600">{{ $arr->document_number }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-900">{{ $arr->rawMaterial->name }}</div>
                                <div class="text-[10px] text-gray-400 font-black uppercase tracking-tighter">{{ $arr->rawMaterial->code }} / Batch: {{ $arr->batch_number }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-tighter
                                    {{ $arr->material_type == 'Import' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}
                                ">
                                    {{ $arr->material_type }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-black text-emerald-600">+{{ number_format($arr->qty, 2) }}</span>
                                <span class="text-gray-400 ml-1">{{ $arr->unit }}</span>
                            </td>
                            <td class="py-4 px-6 text-gray-600">{{ $arr->supplier ?? '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex flex-col items-end">
                                    {!! DNS1D::getBarcodeHTML($arr->barcode_number, 'C128', 0.8, 20) !!}
                                    <span class="text-[8px] font-black mt-1 text-gray-400">{{ $arr->barcode_number }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 italic font-medium">Data kedatangan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-50">
            {{ $arrivals->links() }}
        </div>
    </div>

    <!-- Scanner Modal -->
    <div id="scannerModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl border border-gray-100">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-indigo-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Scan Barcode Material</h3>
                </div>
                <button onclick="closeScanner()" class="p-2 bg-white rounded-xl text-gray-400 hover:text-rose-500 shadow-sm transition-all border border-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div id="reader" class="w-full aspect-video bg-black"></div>
            <div class="p-6 bg-gray-50 text-center">
                <p class="text-xs text-gray-500 font-medium">Arahkan kamera ke barcode material untuk input otomatis.</p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let html5QrCode;

        function openScanner() {
            document.getElementById('scannerModal').classList.remove('hidden');
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 15, qrbox: { width: 300, height: 180 } };
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
        }

        function onScanSuccess(decodedText, decodedResult) {
            // Assume format: CODE-BATCH or just CODE
            const parts = decodedText.split('-');
            document.getElementById('material_code').value = parts[0];
            if (parts[1]) {
                document.getElementById('batch_number').value = parts[1];
            }
            closeScanner();
            alert("Scan Berhasil: " + decodedText);
        }

        function closeScanner() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    document.getElementById('scannerModal').classList.add('hidden');
                }).catch(err => {
                    console.error(err);
                    document.getElementById('scannerModal').classList.add('hidden');
                });
            } else {
                document.getElementById('scannerModal').classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
