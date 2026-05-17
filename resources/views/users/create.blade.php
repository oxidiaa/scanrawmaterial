<x-app-layout>
    <x-slot name="header">
        Tambah User Baru
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
                <div class="p-2 bg-indigo-600 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Formulir Tambah User</h3>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: budi_staff" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="budi@example.com" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Role Akses</label>
                    <select name="role" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        <option value="admin">Admin (Akses Semua)</option>
                        <option value="warehouse">Warehouse Staff (Operasional Gudang)</option>
                        <option value="ppic">PPIC / Supervisor (Dashboard & Laporan)</option>
                    </select>
                    @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    </div>
                </div>

                <div class="pt-6 flex justify-end gap-4">
                    <a href="{{ route('users.index') }}" class="px-6 py-2.5 text-gray-600 hover:text-gray-900 font-bold text-sm transition-all">Batal</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-200">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
