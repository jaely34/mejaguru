<x-user.index title="Database Murid - Meja Guru">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Database Murid</h1>
            <p class="text-slate-400 font-medium mt-1">Kelola seluruh data siswa Anda di satu tempat.</p>
        </div>

        <div class="w-full md:w-96">
            <form action="{{ route('students.index') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                       placeholder="Cari nama siswa atau NISN..." 
                       class="w-full pl-14 pr-6 py-4 bg-white border-2 border-slate-100 focus:border-[#19B5A3] focus:ring-4 focus:ring-teal-50 rounded-[2rem] outline-none font-bold text-slate-600 transition-all shadow-sm group-hover:shadow-md placeholder:text-slate-300">
                
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-[#19B5A3] transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if($search)
                    <a href="{{ route('students.index') }}" class="absolute right-5 top-1/2 -translate-y-1/2 w-6 h-6 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center hover:bg-red-50 hover:text-red-500 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if($search)
        <div class="mb-8 p-4 bg-teal-50/50 border border-teal-100/50 rounded-2xl flex items-center justify-between">
            <p class="text-sm font-bold text-slate-500">
                Menampilkan hasil untuk: <span class="text-[#19B5A3] font-black">"{{ $search }}"</span>
            </p>
            <span class="text-[10px] font-black uppercase tracking-widest text-teal-600 bg-teal-100 px-3 py-1 rounded-full">
                {{ $students->count() }} Murid ditemukan
            </span>
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100">Nama Lengkap Siswa</th>
                        <th class="px-6 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-center">NISN / Nomor Induk</th>
                        <th class="px-6 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-center">Terdaftar di Kelas</th>
                        <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($students as $student)
                    <tr class="group hover:bg-slate-50/40 transition-all">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-[1.2rem] bg-orange-50 flex items-center justify-center text-[#FF7F27] font-black text-sm shadow-sm group-hover:scale-110 transition-transform">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="font-bold text-slate-700 block text-base group-hover:text-[#FF7F27] transition-colors leading-tight">
                                        {{ $student->name }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5 block">Siswa Aktif</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <code class="px-3 py-1.5 bg-slate-100 text-slate-500 rounded-lg text-xs font-black tracking-wider">
                                {{ $student->nisn }}
                            </code>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="flex flex-wrap justify-center gap-1.5">
                                @forelse($student->courses as $course)
                                    <span class="px-3 py-1 bg-teal-50 text-[#19B5A3] rounded-lg text-[10px] font-black border border-teal-100/50">
                                        {{ $course->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] text-slate-300 font-bold italic">Belum masuk kelas</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button class="p-2.5 text-slate-300 hover:text-[#19B5A3] hover:bg-teal-50 rounded-xl transition-all" title="Lihat Profil">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="p-2.5 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Hapus dari Database">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-slate-800 font-black text-lg">Murid tidak ditemukan</h3>
                                <p class="text-slate-400 text-sm max-w-xs mx-auto">Kami tidak dapat menemukan nama atau NISN <span class="text-slate-600 font-bold">"{{ $search }}"</span> di database Anda.</p>
                                <a href="{{ route('students.index') }}" class="mt-6 text-[#19B5A3] font-black text-xs uppercase tracking-widest border-b-2 border-[#19B5A3] pb-1">Lihat Semua Murid</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-user.index>