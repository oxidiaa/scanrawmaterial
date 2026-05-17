<x-app-layout>
    <x-slot name="header">
        Stock Raw Material Export
    </x-slot>

    <!-- Filter & Search Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6">
            <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Monitoring Stok Export</h2>
            <div class="flex gap-2">
                <button onclick="openScanner()" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-black uppercase flex items-center gap-2 hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    Scan Barcode
                </button>
                <button onclick="window.print()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-xs font-black uppercase flex items-center gap-2 hover:bg-gray-200 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Export / Print
                </button>
            </div>
        </div>

        <form action="{{ route('stock_export.index') }}" method="GET" id="searchForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Cari Material / Barcode</label>
                <input type="text" name="search" id="searchInput" value="{{ request('search') }}" placeholder="Kode, Nama, atau Barcode..." class="w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Customer / Tujuan</label>
                <select name="customer" class="w-full border-gray-200 rounded-xl text-sm">
                    <option value="">Semua Tujuan</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->supplier }}" {{ request('customer') == $c->supplier ? 'selected' : '' }}>{{ $c->supplier }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Filter Lokasi Rak</label>
                <select name="rack_id" class="w-full border-gray-200 rounded-xl text-sm">
                    <option value="">Semua Rak</option>
                    @foreach($racks as $r)
                        <option value="{{ $r->id }}" {{ request('rack_id') == $r->id ? 'selected' : '' }}>{{ $r->rack_number }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Status Stok</label>
                <div class="flex gap-2">
                    <select name="status" class="flex-1 border-gray-200 rounded-xl text-sm">
                        <option value="">Semua Status</option>
                        <option value="Aman" {{ request('status') == 'Aman' ? 'selected' : '' }}>Aman (Stok Cukup)</option>
                        <option value="Menipis" {{ request('status') == 'Menipis' ? 'selected' : '' }}>Menipis (Reorder)</option>
                        <option value="Habis" {{ request('status') == 'Habis' ? 'selected' : '' }}>Habis (Urgent)</option>
                    </select>
                    <button type="submit" class="bg-gray-800 text-white p-2 rounded-xl hover:bg-black transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 font-black uppercase tracking-widest">
                        <th class="py-4 px-6 border-b">Material</th>
                        <th class="py-4 px-6 border-b text-center">Barcode</th>
                        <th class="py-4 px-6 border-b">Customer / Tujuan</th>
                        <th class="py-4 px-6 border-b">Saldo Stok</th>
                        <th class="py-4 px-6 border-b">Lokasi Rak</th>
                        <th class="py-4 px-6 border-b">Status</th>
                        <th class="py-4 px-6 border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($stocks as $st)
                        <tr class="hover:bg-indigo-50/30 transition-colors group">
                            <td class="py-4 px-6">
                                <div class="font-black text-gray-900 uppercase">{{ $st->rawMaterial->code }}</div>
                                <div class="text-gray-500 font-medium">{{ $st->rawMaterial->name }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex flex-col items-center">
                                    {!! DNS1D::getBarcodeHTML($st->rawMaterial->barcode, 'C128', 0.8, 20) !!}
                                    <span class="text-[8px] font-black mt-1 text-gray-400">{{ $st->rawMaterial->barcode }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-medium">{{ $st->rawMaterial->supplier ?? '-' }}</td>
                            <td class="py-4 px-6">
                                <div class="text-lg font-black {{ $st->status == 'Habis' ? 'text-rose-600' : ($st->status == 'Menipis' ? 'text-amber-600' : 'text-gray-900') }}">
                                    {{ number_format($st->qty, 2) }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase">{{ $st->rawMaterial->unit }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-lg font-black uppercase tracking-tighter border border-gray-200">
                                    {{ $st->rackLocation->rack_number ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border
                                    {{ $st->status == 'Aman' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                    {{ $st->status == 'Menipis' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                    {{ $st->status == 'Habis' ? 'bg-rose-50 text-rose-700 border-rose-200' : '' }}
                                ">
                                    {{ $st->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('stock_export.show', $st->id) }}" class="bg-white border border-gray-200 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm">
                                    Detail History
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-20 text-center text-gray-400 italic font-medium">Stok export tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">
            {{ $stocks->links() }}
        </div>
    </div>

    <!-- Scanner Modal (Same as Import) -->
    <div id="scannerModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50">
                <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Scan Barcode Cari Material</h3>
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
        function openScanner() {
            document.getElementById('scannerModal').classList.remove('hidden');
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 15, qrbox: { width: 300, height: 180 } };
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
        }
        function onScanSuccess(decodedText) {
            document.getElementById('searchInput').value = decodedText;
            document.getElementById('searchForm').submit();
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
    </script>
</x-app-layout>
