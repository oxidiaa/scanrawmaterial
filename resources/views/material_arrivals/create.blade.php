<x-app-layout>
    <x-slot name="header">
        Input Kedatangan Material
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Form Kedatangan Material</h3>
                <button type="button" onclick="openScanner()" class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-md text-sm font-medium flex items-center gap-2 hover:bg-indigo-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    Scan Barcode
                </button>
            </div>
            
            <form action="{{ route('material_arrivals.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kedatangan</label>
                        <input type="date" name="arrival_date" value="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Dokumen</label>
                        <input type="text" name="doc_number" placeholder="Contoh: INV-2024001" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Material</label>
                        <select name="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Import">Import</option>
                            <option value="Export">Export</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier / Pengirim</label>
                        <input type="text" name="supplier" placeholder="Nama Supplier" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <h4 class="text-sm font-bold text-indigo-800 mb-3 uppercase tracking-wider">Data Material</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Material (Opsional jika baru)</label>
                            <select name="raw_material_id" id="material_select" onchange="toggleManualInput(this)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Material Baru --</option>
                                @foreach($rawMaterials as $rm)
                                    <option value="{{ $rm->id }}" data-name="{{ $rm->name }}" data-unit="{{ $rm->unit }}">{{ $rm->code }} - {{ $rm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="manual_input" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Material</label>
                                <input type="text" name="material_code" id="material_code" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Material</label>
                                <input type="text" name="material_name" id="material_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty Masuk</label>
                        <input type="number" step="0.01" name="qty" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                        <input type="text" name="unit" id="material_unit" placeholder="KG, PCS, etc" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Rak</label>
                        <select name="rack_location_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Rak --</option>
                            @foreach($racks as $rack)
                                <option value="{{ $rack->id }}">{{ $rack->rack_number }} ({{ $rack->warehouse_area }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Batch / Lot</label>
                        <input type="text" name="batch_number" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Barcode (Opsional)</label>
                        <input type="text" name="barcode" id="material_barcode" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('material_arrivals.index') }}" class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">Batal</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scanner Modal (Simple UI) -->
    <div id="scannerModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl w-full max-w-lg overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="font-bold">Scan Barcode Material</h3>
                <button onclick="closeScanner()" class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>
            <div id="reader" class="w-full"></div>
            <div class="p-4 bg-gray-50 text-xs text-center text-gray-500">
                Arahkan barcode ke kamera untuk melakukan scan otomatis.
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        function toggleManualInput(select) {
            const manualInput = document.getElementById('manual_input');
            const codeInput = document.getElementById('material_code');
            const nameInput = document.getElementById('material_name');
            const unitInput = document.getElementById('material_unit');

            if (select.value === "") {
                manualInput.classList.remove('hidden');
                codeInput.required = true;
                nameInput.required = true;
            } else {
                manualInput.classList.add('hidden');
                codeInput.required = false;
                nameInput.required = false;
                
                const selectedOption = select.options[select.selectedIndex];
                nameInput.value = selectedOption.getAttribute('data-name');
                unitInput.value = selectedOption.getAttribute('data-unit');
            }
        }

        let html5QrCode;

        function openScanner() {
            document.getElementById('scannerModal').classList.remove('hidden');
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 150 } };

            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
        }

        function onScanSuccess(decodedText, decodedResult) {
            document.getElementById('material_barcode').value = decodedText;
            document.getElementById('material_code').value = decodedText;
            
            // Try to find material by code in select
            const select = document.getElementById('material_select');
            let found = false;
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].text.startsWith(decodedText)) {
                    select.selectedIndex = i;
                    toggleManualInput(select);
                    found = true;
                    break;
                }
            }
            
            if (!found) {
                select.selectedIndex = 0;
                toggleManualInput(select);
            }

            closeScanner();
            alert("Barcode Berhasil di-Scan: " + decodedText);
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
