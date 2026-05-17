<x-app-layout>
    <x-slot name="header">
        Pengeluaran Raw Material
    </x-slot>

    <!-- Scanner & Info Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Form Section -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-50 bg-rose-50/50 flex justify-between items-center">
                    <h3 class="text-sm font-black text-rose-700 uppercase tracking-widest">Input Pengeluaran (OUT)</h3>
                    <button onclick="openScanner()" class="bg-rose-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase flex items-center gap-2 hover:bg-rose-700 transition-all shadow-lg shadow-rose-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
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

                <form action="{{ route('material_usages.store') }}" method="POST" class="p-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Scan / Kode Material</label>
                            <div class="flex gap-2">
                                <input type="text" name="barcode" id="barcodeInput" required placeholder="Scan atau ketik kode material..." class="flex-1 border-gray-200 rounded-xl font-black text-indigo-600 focus:ring-indigo-500 focus:border-indigo-500">
                                <button type="button" onclick="fetchMaterialInfo()" class="bg-indigo-600 text-white px-4 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all">Cek</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Tanggal Keluar</label>
                            <input type="date" name="usage_date" value="{{ date('Y-m-d') }}" required class="w-full border-gray-200 rounded-xl text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Qty Keluar</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="qty_out" id="qtyInput" required placeholder="0.00" class="w-full border-gray-200 rounded-xl text-sm font-black text-rose-600">
                                <span id="unitBadge" class="absolute right-4 top-2 text-[10px] font-black text-gray-400 uppercase">-</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Tujuan / Line Produksi</label>
                            <input type="text" name="production_line" required placeholder="Contoh: Line A, Dept B" class="w-full border-gray-200 rounded-xl text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">PIC Pengambil</label>
                            <input type="text" name="pic" required placeholder="Nama lengkap staff" class="w-full border-gray-200 rounded-xl text-sm font-bold">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Keterangan / Notes</label>
                            <textarea name="description" rows="2" placeholder="Catatan tambahan..." class="w-full border-gray-200 rounded-xl text-sm"></textarea>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-50 flex justify-end">
                        <button type="submit" id="submitBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black px-12 py-3 rounded-2xl transition-all uppercase tracking-widest text-xs shadow-xl shadow-indigo-100 disabled:opacity-50">
                            Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Material Info Summary -->
        <div class="lg:col-span-1">
            <div id="materialCard" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-6 opacity-40 transition-opacity">
                <div class="p-6 bg-slate-900 text-white">
                    <h3 class="text-xs font-black uppercase tracking-[0.2em] opacity-60">Informasi Material</h3>
                    <div class="mt-4">
                        <p id="infoName" class="text-xl font-black uppercase tracking-tight">Menunggu Scan...</p>
                        <p id="infoCode" class="text-xs font-bold text-indigo-400 mt-1">-</p>
                    </div>
                </div>
                <div class="p-8 space-y-6">
                    <div class="flex flex-col items-center justify-center py-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Sisa Stok Tersedia</p>
                        <p id="infoStock" class="text-4xl font-black text-gray-900">0.00</p>
                        <p id="infoUnit" class="text-xs font-bold text-gray-500 mt-1 uppercase">-</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="p-3 bg-indigo-50 rounded-xl">
                            <p class="text-[8px] font-black text-indigo-400 uppercase tracking-widest">Tipe</p>
                            <p id="infoType" class="text-xs font-black text-indigo-700 mt-1">-</p>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-xl">
                            <p class="text-[8px] font-black text-amber-400 uppercase tracking-widest">Lokasi Rak</p>
                            <p id="infoRack" class="text-xs font-black text-amber-700 mt-1">-</p>
                        </div>
                    </div>
                    <div id="stockWarning" class="hidden bg-rose-50 border border-rose-100 rounded-xl p-4">
                        <p class="text-[10px] font-black text-rose-700 uppercase tracking-widest">Peringatan Stok!</p>
                        <p class="text-xs text-rose-600 mt-1 font-medium">Stok sudah di bawah batas minimum.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Riwayat Pengeluaran Terbaru</h3>
            <form action="{{ route('material_usages.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari PIC / Line / Material..." class="border-gray-200 rounded-lg text-xs w-64">
                <button type="submit" class="bg-gray-800 text-white px-4 py-1 rounded-lg text-xs font-black uppercase hover:bg-black transition-all">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-gray-50 text-gray-400 font-black uppercase tracking-widest">
                    <tr>
                        <th class="py-4 px-6 border-b">Tanggal</th>
                        <th class="py-4 px-6 border-b">Material</th>
                        <th class="py-4 px-6 border-b">Tipe</th>
                        <th class="py-4 px-6 border-b">Qty Keluar</th>
                        <th class="py-4 px-6 border-b">Tujuan / Line</th>
                        <th class="py-4 px-6 border-b">PIC</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($usages as $use)
                        <tr class="hover:bg-rose-50/20 transition-colors">
                            <td class="py-4 px-6 text-gray-500 font-medium">{{ Carbon\Carbon::parse($use->usage_date)->format('d M Y') }}</td>
                            <td class="py-4 px-6">
                                <div class="font-black text-gray-900 uppercase">{{ $use->rawMaterial->code }}</div>
                                <div class="text-[10px] text-gray-500 font-bold">{{ $use->rawMaterial->name }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-tighter
                                    {{ $use->type == 'Import' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}
                                ">{{ $use->type }}</span>
                            </td>
                            <td class="py-4 px-6 font-black text-rose-600 text-sm">
                                -{{ number_format($use->qty, 2) }} <span class="text-[9px] text-gray-400">{{ $use->unit }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-gray-700">{{ $use->production_line }}</td>
                            <td class="py-4 px-6 text-gray-500 font-medium">{{ $use->pic }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center text-gray-400 italic">Belum ada riwayat pengeluaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">
            {{ $usages->links() }}
        </div>
    </div>

    <!-- Scanner Modal -->
    <div id="scannerModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Scan Barcode Material (OUT)</h3>
                <button onclick="closeScanner()" class="p-2 text-gray-400 hover:text-rose-500 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div id="reader" class="w-full aspect-video bg-black"></div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let html5QrCode;
        let currentStockQty = 0;

        function openScanner() {
            document.getElementById('scannerModal').classList.remove('hidden');
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 15, qrbox: { width: 300, height: 180 } };
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
        }

        function onScanSuccess(decodedText) {
            document.getElementById('barcodeInput').value = decodedText;
            fetchMaterialInfo();
            closeScanner();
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

        async function fetchMaterialInfo() {
            const barcode = document.getElementById('barcodeInput').value;
            if (!barcode) return;

            try {
                const response = await fetch(`/api/material-info?barcode=${barcode}`);
                const data = await response.json();

                if (data.success) {
                    document.getElementById('materialCard').classList.remove('opacity-40');
                    document.getElementById('infoName').textContent = data.name;
                    document.getElementById('infoCode').textContent = data.code;
                    document.getElementById('infoStock').textContent = data.stock_qty.toLocaleString();
                    document.getElementById('infoUnit').textContent = data.unit;
                    document.getElementById('unitBadge').textContent = data.unit;
                    document.getElementById('infoType').textContent = data.type;
                    document.getElementById('infoRack').textContent = data.rack;
                    
                    currentStockQty = data.stock_qty;

                    if (data.stock_qty < data.min_stock) {
                        document.getElementById('stockWarning').classList.remove('hidden');
                    } else {
                        document.getElementById('stockWarning').classList.add('hidden');
                    }

                    document.getElementById('submitBtn').disabled = false;
                } else {
                    alert(data.message);
                    resetInfo();
                }
            } catch (error) {
                console.error('Error fetching material info:', error);
            }
        }

        function resetInfo() {
            document.getElementById('materialCard').classList.add('opacity-40');
            document.getElementById('infoName').textContent = "Menunggu Scan...";
            document.getElementById('infoCode').textContent = "-";
            document.getElementById('infoStock').textContent = "0.00";
            document.getElementById('infoUnit').textContent = "-";
            document.getElementById('unitBadge').textContent = "-";
            document.getElementById('infoType').textContent = "-";
            document.getElementById('infoRack').textContent = "-";
            document.getElementById('submitBtn').disabled = true;
            currentStockQty = 0;
        }

        // Real-time stock validation
        document.getElementById('qtyInput').addEventListener('input', function() {
            const val = parseFloat(this.value);
            if (val > currentStockQty) {
                this.classList.add('border-rose-500', 'bg-rose-50');
                document.getElementById('submitBtn').disabled = true;
                alert("Peringatan: Qty keluar melebihi stok tersedia!");
            } else {
                this.classList.remove('border-rose-500', 'bg-rose-50');
                document.getElementById('submitBtn').disabled = false;
            }
        });
    </script>
</x-app-layout>
