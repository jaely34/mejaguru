<x-sub-layout>
    <section class="relative bg-white py-16 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-150 h-150 bg-blue-50/50 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-50/50 rounded-full blur-3xl opacity-40"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-2 bg-teal-50 text-teal-600 text-[10px] font-bold uppercase tracking-[0.2em] rounded-full mb-4">
                    Suara Pengguna
                </span>
                <h1 class="text-4xl font-black text-slate-900 mb-4">
                    Bantu Kami Jadi <span class="text-[#F78F21]">Lebih Baik.</span>
                </h1>
                <p class="text-slate-500 max-w-xl mx-auto text-sm leading-relaxed">
                    Punya ide fitur baru atau menemukan kendala? Masukan Anda adalah energi kami untuk terus berinovasi bagi pendidikan Indonesia.
                </p>
            </div>

            @if(session('success'))
            <div class="mb-8 animate-bounce">
                <div class="bg-teal-500 text-white px-6 py-4 rounded-2xl shadow-lg shadow-teal-200 flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            </div>
            @endif

            <div class="bg-white p-8 md:p-12 rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-slate-50">
                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 text-center lg:text-left">Pilih Jenis Masukan</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="category" value="ide_fitur" class="peer sr-only" checked>
                                <div class="p-4 bg-slate-50 border-2 border-transparent rounded-2xl flex flex-col items-center text-center transition-all peer-checked:border-[#F78F21] peer-checked:bg-orange-50/30 group-hover:bg-slate-100">
                                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-[#F78F21] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">Ide Fitur</span>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="category" value="lapor_bug" class="peer sr-only">
                                <div class="p-4 bg-slate-50 border-2 border-transparent rounded-2xl flex flex-col items-center text-center transition-all peer-checked:border-red-400 peer-checked:bg-red-50/30 group-hover:bg-slate-100">
                                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-red-500 mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">Lapor Bug</span>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="category" value="lainnya" class="peer sr-only">
                                <div class="p-4 bg-slate-50 border-2 border-transparent rounded-2xl flex flex-col items-center text-center transition-all peer-checked:border-teal-400 peer-checked:bg-teal-50/30 group-hover:bg-slate-100">
                                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-teal-500 mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">Lainnya</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Anda</label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('email') @enderror">
                                @error('email') <p class="text-[10px] text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Seberapa Puas Anda?</label>
                                <div class="relative">
                                    <select name="satisfaction" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium appearance-none">
                                        <option value="sangat_puas">Sangat Puas</option>
                                        <option value="puas">Puas</option>
                                        <option value="cukup">Cukup</option>
                                        <option value="kurang">Kurang</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tuliskan Detail Masukan</label>
                            <textarea name="content" rows="5" placeholder="Ceritakan detail masukan atau ide fitur baru Anda..." required
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium resize-none @error('content') @enderror">{{ old('content') }}</textarea>
                            @error('content') <p class="text-[10px] text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <button type="submit" class="w-full py-5 bg-slate-900 text-white rounded-4xl font-black text-sm shadow-2xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 flex items-center justify-center gap-3 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-linear-to-tr from-blue-400 to-yellow-400 opacity-20 blur-xl group-hover:opacity-40 transition-opacity"></div>
                        <span class="relative z-10">Kirim Masukan</span>
                        <svg class="w-4 h-4 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </button>
                </form>
            </div>

            <div class="mt-20">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 px-4 gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">Ide Fitur Terpopuler</h2>
                        <p class="text-sm text-slate-400 font-medium">Lihat apa yang sedang kami rencanakan dari saran para Guru.</p>
                    </div>
                    <a href="#" class="text-xs font-bold text-[#F78F21] hover:underline uppercase tracking-[0.2em]">Lihat Semua →</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-8 bg-slate-50 border border-slate-100 rounded-[2.5rem] group hover:bg-white hover:shadow-2xl hover:shadow-slate-200 transition-all duration-500">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-blue-100 text-blue-600 text-[10px] font-black rounded-lg uppercase tracking-wider">Sedang Dikerjakan</span>
                            <div class="flex items-center gap-1 text-orange-500">
                                <span class="text-xs font-black">124</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.106-1.79V10.333l-2.8-2.4a4 4 0 00-.8-2.4V3a1 1 0 00-1-1 2 2 0 00-2 2v4H5.56l-1.2 6a2 2 0 001.962 1.608h5.416a4 4 0 012.094.6z" /></svg>
                            </div>
                        </div>
                        <h4 class="text-lg font-black text-slate-900 mb-2">Mode Offline Apps</h4>
                        <p class="text-sm text-slate-500 leading-relaxed mb-6">Kemampuan untuk input nilai tanpa koneksi internet dan sinkronisasi otomatis saat online.</p>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-200 border-2 border-white"></div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Diusulkan oleh Bpk. Budi</span>
                        </div>
                    </div>

                    <div class="p-8 bg-slate-50 border border-slate-100 rounded-[2.5rem] group hover:bg-white hover:shadow-2xl hover:shadow-slate-200 transition-all duration-500">
                        <div class="flex justify-between items-start mb-6">
                            <span class="px-3 py-1 bg-teal-100 text-teal-600 text-[10px] font-black rounded-lg uppercase tracking-wider">Tahap Diskusi</span>
                            <div class="flex items-center gap-1 text-slate-300 group-hover:text-orange-500 transition-colors">
                                <span class="text-xs font-black">89</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" /></svg>
                            </div>
                        </div>
                        <h4 class="text-lg font-black text-slate-900 mb-2">Integrasi Kalender Akademik</h4>
                        <p class="text-sm text-slate-500 leading-relaxed mb-6">Fitur jadwal mengajar yang langsung terhubung dengan Google Calendar atau Apple Calendar.</p>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-200 border-2 border-white"></div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Diusulkan oleh Ibu Siti</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</x-sub-layout>