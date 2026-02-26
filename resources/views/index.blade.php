<x-app>
    <section class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden bg-slate-50">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-[#f0f9f9] rounded-l-[5rem] hidden lg:block"></div>
        
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center relative z-10">
            <div>
                <span class="inline-block px-4 py-2 bg-teal-50 text-teal-600 rounded-full text-xs font-black tracking-widest mb-6 uppercase">
                    Revolutionizing Education ⚡
                </span>
                <h1 class="text-5xl lg:text-7xl font-black text-slate-900 leading-[1.1] mb-6">
                    Merapikan <span class="text-[#F78F21]">Administrasi</span>, Menambah Fokus Mengajar.
                </h1>
                <p class="text-lg text-slate-500 font-medium mb-10 leading-relaxed max-w-md">
                    Meja Guru membantu Bapak/Ibu guru mengelola modul ajar, data siswa, dan tugas harian tanpa ribet.
                </p>
            </div>
            
            <div class="relative lg:h-150 flex items-center justify-center">
                <div class="w-full aspect-video lg:h-112.5 bg-white rounded-[3rem] shadow-2xl p-3 border border-slate-100 rotate-2 group hover:rotate-0 transition-all duration-500 overflow-hidden">
                    <div class="w-full h-full rounded-4xl overflow-hidden">
                        <img src="{{ asset('images/buku.jpg') }}" 
                            alt="Preview Dashboard Meja Guru" 
                            class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-[#F78F21]/10 rounded-full blur-2xl z-0"></div>
                <div class="absolute -top-6 -left-6 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl z-0"></div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-4xl font-black text-slate-900 mb-4">Kenapa Memilih Meja Guru?</h2>
                <p class="text-slate-500 font-medium">Dirancang khusus untuk kebutuhan pendidikan di Indonesia.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-10 rounded-[3rem] bg-[#fdfaf5] border border-orange-50 transition-all hover:shadow-xl">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center mb-8">
                         <svg class="w-6 h-6 text-[#F78F21]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                         </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">Modul Ajar Digital</h3>
                    <p class="text-slate-600 text-sm leading-relaxed font-medium">Buat RPP dan Modul Ajar hanya dengan beberapa klik. Simpan dan cetak kapan saja.</p>
                </div>

                <div class="p-10 rounded-[3rem] bg-[#f0f9f9] border border-teal-50 transition-all hover:shadow-xl">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center mb-8">
                         <svg class="w-6 h-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                         </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">Manajemen Siswa</h3>
                    <p class="text-slate-600 text-sm leading-relaxed font-medium">Kelola database siswa, nilai, dan absensi tanpa perlu kertas yang menumpuk.</p>
                </div>

                <div class="p-10 rounded-[3rem] bg-blue-50/30 border border-blue-50 transition-all hover:shadow-xl">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center mb-8">
                         <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                         </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">Proses Kilat</h3>
                    <p class="text-slate-600 text-sm leading-relaxed font-medium">Semua data terpusat di cloud, bisa diakses dari smartphone maupun laptop.</p>
                </div>
            </div>
        </div>
    </section>
</x-app>