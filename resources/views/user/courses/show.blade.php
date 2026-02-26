<x-user.index title="Kelas: {{ $course->name }}">
    
    <div class="mb-6">
        <a href="{{ route('courses.index') }}" class="text-slate-400 hover:text-slate-600 font-bold text-sm flex items-center gap-2 transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Kelas
        </a>
    </div>

    @if(session('success'))
    <div class="mb-8 p-4 bg-teal-50 border border-teal-100 text-[#19B5A3] rounded-2xl font-bold text-sm flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7" /></svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 bg-[#FF7F27] text-white rounded-[1.5rem] flex items-center justify-center text-2xl font-black shadow-lg shadow-orange-500/20">
                {{ substr($course->name, 0, 1) }}
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-black uppercase tracking-widest">{{ $course->grade }}</span>
                    <span class="px-3 py-1 bg-teal-50 text-[#19B5A3] rounded-lg text-[10px] font-black uppercase tracking-widest">Semester {{ $course->semester }}</span>
                </div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ $course->name }}</h1>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm sticky top-6">
                <h3 class="font-black text-slate-800 mb-2 text-lg tracking-tight">Tambah Murid</h3>
                <p class="text-slate-400 text-xs font-bold mb-6 italic">Murid akan otomatis terhubung ke kelas ini.</p>
                
                <form action="{{ route('courses.addStudent', $course->id) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 pl-1 mb-2 block">Nama Lengkap Murid</label>
                        <input type="text" name="name" required placeholder="Misal: Budi Santoso"
                               class="w-full px-5 py-3.5 bg-slate-50 border-2 border-transparent focus:border-[#FF7F27] focus:bg-white rounded-2xl font-bold text-sm outline-none transition-all">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 pl-1 mb-2 block">NIS</label>
                            <input type="text" name="nis" required placeholder="12345"
                                   class="w-full px-5 py-3.5 bg-slate-50 border-2 border-transparent focus:border-[#FF7F27] focus:bg-white rounded-2xl font-bold text-sm outline-none transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 pl-1 mb-2 block">NISN</label>
                            <input type="text" name="nisn" required placeholder="00123456"
                                   class="w-full px-5 py-3.5 bg-slate-50 border-2 border-transparent focus:border-[#FF7F27] focus:bg-white rounded-2xl font-bold text-sm outline-none transition-all">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-slate-800 text-white rounded-2xl font-black text-sm hover:bg-[#FF7F27] transition-all shadow-lg shadow-slate-200 active:scale-95">
                        Daftarkan ke Kelas
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50">
                    <h3 class="font-black text-slate-800 text-lg tracking-tight">Daftar Murid Terdaftar</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Nama Murid</th>
                                <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">NIS</th>
                                <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">NISN</th>
                                <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($course->students as $student)
                            <tr class="group hover:bg-slate-50/30 transition-all">
                                <td class="px-8 py-5">
                                    <span class="font-bold text-slate-700 block text-base">{{ $student->name }}</span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-xs font-bold">{{ $student->nis }}</span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1 bg-teal-50 text-[#19B5A3] rounded-lg text-xs font-bold">{{ $student->nisn }}</span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <form action="#" method="POST" class="inline" onsubmit="return confirm('Keluarkan murid dari kelas?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-300 hover:text-red-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-slate-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                        <h4 class="text-slate-800 font-black text-base">Belum ada murid</h4>
                                        <p class="text-slate-400 text-xs font-bold mt-1">Gunakan form di samping untuk mulai mengisi database kelas ini.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-user.index>