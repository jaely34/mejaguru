<x-user.index title="Manajemen Kelas - Meja Guru">
    
    <div x-data="{ 
        openModal: false, 
        openEditModal: false, 
        editData: {id: '', name: '', grade: '', semester: ''} 
    }">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Kelas</h1>
                <p class="text-slate-400 font-medium mt-1">Kelola daftar mata pelajaran dan rombel Anda.</p>
            </div>
            
            <button @click="openModal = true" class="inline-flex items-center justify-center gap-2 px-6 py-4 bg-[#FF7F27] text-white rounded-2xl font-black text-sm shadow-lg shadow-orange-500/30 hover:scale-105 transition-all outline-none">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kelas Baru
            </button>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-teal-50 border border-teal-100 text-[#19B5A3] rounded-2xl font-bold text-sm flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100">Mata Pelajaran</th>
                            <th class="px-6 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-center">Nama Kelas</th>
                            <th class="px-6 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-center">Siswa</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.15em] text-slate-400 border-b border-slate-100 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($courses as $course)
                        <tr class="group hover:bg-slate-50/40 transition-all">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-[#19B5A3] font-black text-xs uppercase group-hover:bg-[#19B5A3] group-hover:text-white transition-all">
                                        {{ substr($course->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('courses.show', $course->slug) }}" 
                                        class="font-bold text-slate-700 block text-base hover:text-[#FF7F27] transition-colors hover:underline decoration-orange-500/30 decoration-2 underline-offset-4">
                                            {{ $course->name }}
                                        </a>
                                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider italic">Semester {{ $course->semester }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <span class="inline-block px-4 py-1.5 bg-slate-100 text-slate-600 rounded-lg text-xs font-black">{{ $course->grade }}</span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <span class="text-sm font-black text-slate-700">{{ $course->students_count ?? 0 }}</span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="openEditModal = true; editData = { id: '{{ $course->id }}', name: '{{ $course->name }}', grade: '{{ $course->grade }}', semester: '{{ $course->semester }}' }" 
                                            class="p-2.5 text-slate-300 hover:text-blue-500 hover:bg-blue-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </button>

                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kelas?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2.5 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-1.123a2.25 2.25 0 00-2.25-2.25h-4.5a2.25 2.25 0 00-2.25 2.25v1.123m10.613 0a48.11 48.11 0 01-8.126 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-8 py-20 text-center text-slate-400 italic">Belum ada kelas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="openModal = false" class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl">
                <h2 class="text-2xl font-black text-slate-800 mb-6">Tambah Kelas</h2>
                <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="text" name="name" placeholder="Mata Pelajaran" required class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold border-2 border-transparent focus:border-orange-500 transition-all">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="grade" placeholder="Rombel" required class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold border-2 border-transparent focus:border-orange-500 transition-all">
                        <select name="semester" class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="openModal = false" class="flex-1 font-black text-slate-400">Batal</button>
                        <button type="submit" class="flex-[2] py-4 bg-[#FF7F27] text-white rounded-2xl font-black shadow-lg shadow-orange-500/20">Simpan Kelas</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="openEditModal = false" class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl">
                <h2 class="text-2xl font-black text-slate-800 mb-6">Edit Kelas</h2>
                <form :action="'/courses/' + editData.id" method="POST" class="space-y-5">
                    @csrf @method('PUT')
                    <input type="text" name="name" x-model="editData.name" required class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold border-2 border-transparent focus:border-blue-500 transition-all">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="grade" x-model="editData.grade" required class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold border-2 border-transparent focus:border-blue-500 transition-all">
                        <select name="semester" x-model="editData.semester" class="w-full px-6 py-4 bg-slate-50 rounded-2xl outline-none font-bold">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="openEditModal = false" class="flex-1 font-black text-slate-400">Batal</button>
                        <button type="submit" class="flex-[2] py-4 bg-blue-500 text-white rounded-2xl font-black shadow-lg shadow-blue-500/20">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-user.index>