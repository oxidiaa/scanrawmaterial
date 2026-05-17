<x-app-layout>
    <x-slot name="header">
        Edit Data User
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
                <div class="p-2 bg-indigo-600 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Edit User: {{ $user->name }}</h3>
            </div>
            
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Role Akses</label>
                    <select name="role" required class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin (Akses Semua)</option>
                        <option value="warehouse" {{ $user->role == 'warehouse' ? 'selected' : '' }}>Warehouse Staff (Operasional Gudang)</option>
                        <option value="ppic" {{ $user->role == 'ppic' ? 'selected' : '' }}>PPIC / Supervisor (Dashboard & Laporan)</option>
                    </select>
                    @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-100">
                    <p class="text-xs text-yellow-800 font-medium mb-4">Kosongkan password jika tidak ingin mengubahnya.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                            <input type="password" name="password" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-white">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-white">
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex justify-end gap-4">
                    <a href="{{ route('users.index') }}" class="px-6 py-2.5 text-gray-600 hover:text-gray-900 font-bold text-sm transition-all">Batal</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-200">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
