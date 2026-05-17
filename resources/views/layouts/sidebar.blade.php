<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-[#0f172a] text-slate-400 transition-transform duration-300 transform -translate-x-full md:relative md:translate-x-0 md:flex flex-col shadow-2xl shadow-black/50 border-r border-white/5">
    <!-- Brand -->
    <div class="h-20 flex items-center px-8 border-b border-white/5">
        <div class="h-10 w-10 bg-gradient-to-tr from-indigo-600 to-blue-500 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg shadow-indigo-600/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
        </div>
        <h1 class="text-xl font-black text-white uppercase tracking-tighter italic">SCAN<span class="text-indigo-500">MAT</span></h1>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-8 space-y-1.5 overflow-y-auto custom-scrollbar">
        @php
            $role = strtolower(auth()->user()->role);
        @endphp

        <!-- General Section -->
        @if($role === 'admin' || $role === 'ppic' || $role === 'supervisor')
        <div class="px-4 mb-2">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">General</p>
        </div>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="font-bold text-sm tracking-tight">Dashboard</span>
        </a>
        @endif

        <!-- Operations Section -->
        @if($role === 'admin' || $role === 'warehouse staff' || $role === 'warehouse')
        <div class="px-4 mt-8 mb-2">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Warehouse Ops</p>
        </div>
        <a href="{{ route('material_arrivals.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('material_arrivals.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Kedatangan</span>
        </a>
        <a href="{{ route('stock_import.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('stock_import.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Stock Import</span>
        </a>
        <a href="{{ route('stock_export.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('stock_export.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Stock Export</span>
        </a>
        <a href="{{ route('rack_locations.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('rack_locations.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Nomor Rak</span>
        </a>
        <a href="{{ route('material_usages.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('material_usages.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Pengeluaran</span>
        </a>
        @endif

        <!-- Intelligence Section -->
        @if($role === 'admin' || $role === 'ppic' || $role === 'supervisor')
        <div class="px-4 mt-8 mb-2">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Intelligence</p>
        </div>
        <a href="{{ route('reports.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Laporan</span>
        </a>
        <a href="{{ route('clustering.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('clustering.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">AI Clustering</span>
        </a>
        @endif

        <!-- Systems Section -->
        @if($role === 'admin')
        <div class="px-4 mt-8 mb-2">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Systems</p>
        </div>
        <a href="{{ route('users.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all group {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="font-bold text-sm tracking-tight text-white/90 group-hover:text-white">Users</span>
        </a>
        @endif
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-white/5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 rounded-2xl text-rose-500 font-bold text-sm hover:bg-rose-500/10 transition-all group">
                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout Account
            </button>
        </form>
    </div>
</aside>
