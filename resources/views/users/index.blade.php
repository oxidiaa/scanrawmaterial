<x-app-layout>
    <x-slot name="header">
        User Management
    </x-slot>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Pengguna Sistem</h2>
        <a href="{{ route('users.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors font-bold uppercase text-xs tracking-widest shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            Tambah User
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <form action="{{ route('users.index') }}" method="GET" class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 border-b border-gray-100">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Cari User</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau Username..." class="w-full border-gray-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Filter Role</label>
                <select name="role" class="w-full border-gray-200 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="warehouse" {{ request('role') == 'warehouse' ? 'selected' : '' }}>Warehouse Staff</option>
                    <option value="ppic" {{ request('role') == 'ppic' ? 'selected' : '' }}>PPIC / Supervisor</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded-lg text-sm transition-colors">Terapkan Filter</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-[10px] font-bold uppercase tracking-widest">
                        <th class="py-4 px-6 border-b">Nama Lengkap</th>
                        <th class="py-4 px-6 border-b">Username</th>
                        <th class="py-4 px-6 border-b text-center">Role</th>
                        <th class="py-4 px-6 border-b">Dibuat Pada</th>
                        <th class="py-4 px-6 border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="text-sm hover:bg-indigo-50/30 transition-colors">
                            <td class="py-4 px-6 font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $user->username }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                                    {{ $user->role == 'admin' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                    {{ $user->role == 'warehouse' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $user->role == 'ppic' ? 'bg-cyan-100 text-cyan-700' : '' }}
                                ">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-gray-500 text-xs">{{ $user->created_at->format('d M Y, H:i') }}</td>
                            <td class="py-4 px-6 text-right flex justify-end gap-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400 italic">User tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
