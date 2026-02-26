<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-50 bg-black/20 backdrop-blur-sm lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
       class="fixed top-0 left-0 z-50 w-64 h-screen bg-white border-r border-slate-100 transition-transform duration-300 lg:translate-x-0 font-sans">
    
    <div class="flex flex-col h-full px-6 py-6">
        
        <div class="flex items-center justify-between mb-10 px-2">
            <a href="/" target="_blank" class="flex items-center gap-0 group">
                <img src="{{ asset('images/logo-ikon.png') }}" class="h-9 w-auto">
                <img src="{{ asset('images/MEJA.png') }}" class="h-10 w-auto object-contain">
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:bg-slate-50 rounded-xl">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-2">
            
            <a href="{{ route('dashboardUser') }}" 
               class="flex items-center gap-4 px-4 py-3 rounded-2xl font-bold transition-all group {{ request()->routeIs('dashboardUser') ? 'bg-[#FF7F27] text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-[#19B5A3] hover:bg-teal-50/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboardUser') ? 'text-white' : 'opacity-50 group-hover:opacity-100' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="text-sm tracking-tight">Dashboard</span>
            </a>

            <a href="{{ route('courses.index') }}" 
               class="flex items-center gap-4 px-4 py-3 rounded-2xl font-bold transition-all group {{ request()->routeIs('courses.*') ? 'bg-[#FF7F27] text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-[#19B5A3] hover:bg-teal-50/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('courses.*') ? 'text-white' : 'opacity-50 group-hover:opacity-100' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                </svg>
                <span class="text-sm tracking-tight">Course</span>
            </a>

            <a href="{{ route('students.index') }}" 
               class="flex items-center gap-4 px-4 py-3 rounded-2xl font-bold transition-all group {{ request()->routeIs('students.*') ? 'bg-[#FF7F27] text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-[#19B5A3] hover:bg-teal-50/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('students.*') ? 'text-white' : 'opacity-50 group-hover:opacity-100' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="text-sm tracking-tight">Students</span>
            </a>

            <a href="#" 
               class="flex items-center gap-4 px-4 py-3 rounded-2xl font-bold transition-all group {{ request()->routeIs('assessments.*') ? 'bg-[#FF7F27] text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-[#19B5A3] hover:bg-teal-50/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('assessments.*') ? 'text-white' : 'opacity-50 group-hover:opacity-100' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span class="text-sm tracking-tight">Assessments</span>
            </a>

            <a href="#" 
               class="flex items-center gap-4 px-4 py-3 rounded-2xl font-bold transition-all group {{ request()->routeIs('analytics.*') ? 'bg-[#FF7F27] text-white shadow-lg shadow-orange-500/20' : 'text-slate-400 hover:text-[#19B5A3] hover:bg-teal-50/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('analytics.*') ? 'text-white' : 'opacity-50 group-hover:opacity-100' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span class="text-sm tracking-tight">Analytics</span>
            </a>

        </nav>

        <div class="pt-6 border-t border-slate-50">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="flex items-center gap-4 w-full px-4 py-3 text-red-400 hover:bg-red-50 rounded-2xl transition-all group">
                    <div class="p-2 bg-red-50 group-hover:bg-red-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4" />
                        </svg>
                    </div>
                    <span class="text-sm font-black uppercase tracking-widest">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>