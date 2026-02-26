<x-user.index>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Dashboard Guru</h1>
        </div>
        <button class="px-5 py-2.5 bg-[#0F2D52] text-white rounded-xl text-xs font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-blue-900/10">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 4v16m8-8H4"/></svg>
            Add Course
            <svg class="w-3 h-3 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 9l-7 7-7-7"/></svg>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        @php $stats = [
            ['title' => 'Grade in past 30 days', 'val' => '144', 'sub' => '+12 from last month', 'color' => 'bg-orange-50', 'text' => 'text-orange-600', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['title' => 'Total Students', 'val' => '156', 'sub' => '+8 new this Semester', 'color' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['title' => 'Pending to Grade', 'val' => '24', 'sub' => '-5 from yesterday', 'color' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
            ['title' => 'Time Saved (30 Days)', 'val' => '18.5 hrs', 'sub' => '+12 hours saved', 'color' => 'bg-teal-50', 'text' => 'text-teal-600', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['title' => 'Active Courses', 'val' => '4', 'sub' => 'Ongoing', 'color' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253']
        ]; @endphp

        @foreach($stats as $s)
        <div class="bg-white p-5 rounded-2xl border border-slate-50 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 {{ $s['color'] }} {{ $s['text'] }} rounded-lg flex items-center justify-center border border-current opacity-70">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="{{ $s['icon'] }}" /></svg>
                </div>
                <span class="text-2xl font-black text-slate-800 tracking-tighter italic">{{ $s['val'] }}</span>
            </div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-tight mb-1">{{ $s['title'] }}</p>
            <p class="text-[10px] font-medium text-slate-400">{{ $s['sub'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-50 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-sm font-black text-[#0F2D52] tracking-wide uppercase">Assessment Completion</h3>
                <select class="text-[10px] font-bold bg-slate-50 border-none rounded-lg focus:ring-0">
                    <option italic>July 2025</option>
                </select>
            </div>
            <div class="h-64 flex items-end justify-between px-4 pb-2">
                @foreach([40, 60, 45, 80, 75] as $height)
                    <div class="w-10 bg-blue-100 rounded-t-lg transition-all hover:bg-blue-300" style="height: {{ $height }}%"></div>
                    <div class="w-10 bg-green-50 rounded-t-lg transition-all hover:bg-green-200" style="height: {{ $height - 20 }}%"></div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-50 shadow-sm">
            <h3 class="text-sm font-black text-[#0F2D52] tracking-wide uppercase mb-6">Quick Actions</h3>
            <div class="space-y-3">
                @foreach(['Review Pending Grades', 'Manage Students', 'Create Assessments'] as $action)
                <button class="w-full flex justify-between items-center p-4 bg-slate-50 hover:bg-blue-50 hover:text-blue-600 rounded-2xl transition-all group font-bold text-xs text-slate-600">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                        {{ $action }}
                    </div>
                    <svg class="w-4 h-4 opacity-30 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M9 5l7 7-7 7"/></svg>
                </button>
                @endforeach
            </div>
        </div>
    </div>
</x-user.index>