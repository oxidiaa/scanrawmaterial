<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#0f172a] py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Background Decorative Elements -->
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-md w-full space-y-8 bg-white/5 backdrop-blur-2xl p-10 rounded-[2.5rem] border border-white/10 relative z-10 shadow-2xl shadow-black/50">
            <div>
                <div class="mx-auto h-20 w-20 bg-gradient-to-tr from-indigo-600 to-blue-500 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-indigo-500/20">
                    <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <h2 class="mt-8 text-center text-4xl font-black text-white uppercase tracking-tighter">
                    SCAN<span class="text-indigo-400">MATERIAL</span>
                </h2>
                <p class="mt-2 text-center text-[10px] font-black text-indigo-300 uppercase tracking-[0.3em] opacity-60">
                    Advanced Inventory System
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-400 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="space-y-4">
                    <div class="group">
                        <label class="block text-[10px] font-black text-white/40 uppercase tracking-widest mb-1.5 ml-2 group-focus-within:text-indigo-400 transition-colors">Username</label>
                        <input id="username" name="username" type="text" autocomplete="username" required 
                            class="appearance-none block w-full px-5 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white/10 transition-all font-bold" 
                            placeholder="Enter username" value="{{ old('username') }}">
                        @error('username')
                            <p class="mt-2 text-rose-400 text-[10px] font-black uppercase tracking-tight ml-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="group">
                        <label class="block text-[10px] font-black text-white/40 uppercase tracking-widest mb-1.5 ml-2 group-focus-within:text-indigo-400 transition-colors">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="appearance-none block w-full px-5 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white/10 transition-all font-bold" 
                            placeholder="Enter password">
                        @error('password')
                            <p class="mt-2 text-rose-400 text-[10px] font-black uppercase tracking-tight ml-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between px-2">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 bg-white/5 border-white/10 text-indigo-600 focus:ring-indigo-500 rounded cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-[11px] font-bold text-white/60 cursor-pointer hover:text-white transition-all">
                            Remember Access
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-xs font-black rounded-2xl text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all uppercase tracking-[0.2em] shadow-xl shadow-indigo-600/40 active:scale-[0.98]">
                        Sign In Now
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Info -->
        <div class="absolute bottom-8 w-full text-center z-10">
            <p class="text-[10px] font-black text-white/20 uppercase tracking-[0.2em]">© 2026 ScanMaterial Logistics Division</p>
        </div>
    </div>
</x-guest-layout>
