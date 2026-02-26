<nav class="fixed top-0 left-0 right-0 lg:left-64 bg-white/80 backdrop-blur-md border-b border-slate-100 z-40 transition-all duration-300">
    <div class="px-4 lg:px-8 py-3 flex justify-between items-center">
        
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen = true" class="lg:hidden p-2 text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-2 md:gap-4">
            
            <div class="relative hidden md:block mr-2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari materi..." 
                    class="w-48 lg:w-64 pl-11 pr-4 py-2 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold focus:ring-2 focus:ring-teal-100 focus:bg-white outline-none transition-all">
            </div>

            <div class="flex items-center">
                <button class="relative p-2 text-slate-400 hover:bg-slate-50 hover:text-[#19B5A3] rounded-xl transition-all group">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
                </button>
            </div>

            <div class="h-6 w-px bg-slate-100 mx-1"></div>

            <div class="flex items-center gap-3 pl-1">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] font-black text-slate-300 uppercase leading-none mb-1">Guru</p>
                    <p class="text-sm font-black text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#FF7F27] flex items-center justify-center text-white font-black text-sm border-2 border-orange-100 shadow-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>

        </div>
    </div>
</nav>