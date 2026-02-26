<x-sub-layout>
    <section class="relative bg-white py-16 overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-teal-50 rounded-full blur-3xl opacity-50"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl mb-12">
                <span class="text-[#F78F21] font-bold text-xs uppercase tracking-[0.2em]">Our Culture</span>
                <h1 class="text-4xl font-black text-slate-900 mt-2 mb-4">Cara Kami Bekerja untuk <br><span class="text-teal-500">Masa Depan Pendidikan</span></h1>
                <p class="text-slate-500 text-base leading-relaxed">
                    Kami tidak hanya membangun kode, kami membangun solusi. Di Meja Guru, setiap guru didorong untuk berpikir seperti seorang pengajar: sabar, detail, dan solutif.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-white hover:shadow-2xl hover:shadow-orange-100 transition-all duration-500 border border-transparent hover:border-orange-100">
                    <div class="w-14 h-14 bg-orange-100 text-[#F78F21] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-3">Inovasi Berbasis Empati</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Kami selalu bertanya: "Apakah ini benar-benar membantu guru?". Setiap fitur yang kami ciptakan harus mampu memangkas waktu administratif yang membosankan.
                    </p>
                </div>

                <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-white hover:shadow-2xl hover:shadow-teal-100 transition-all duration-500 border border-transparent hover:border-teal-100">
                    <div class="w-14 h-14 bg-teal-50 text-teal-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-3">Gesit & Cepat</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Dunia pendidikan terus berubah. Kami bekerja dengan ritme cepat untuk memastikan Meja Guru selalu relevan dengan kebijakan kurikulum terbaru.
                    </p>
                </div>

                <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-white hover:shadow-2xl hover:shadow-slate-200 transition-all duration-500 border border-transparent hover:border-slate-200">
                    <div class="w-14 h-14 bg-slate-200 text-slate-700 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-3">Integritas Tanpa Kompromi</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Data sekolah dan murid adalah amanah. Kami menanamkan budaya teliti dan disiplin tinggi dalam menjaga keamanan privasi setiap pengguna.
                    </p>
                </div>

            </div>

            <div class="mt-16 p-10 bg-linear-to-br from-slate-900 to-slate-800 rounded-[3rem] text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-linear-to-tr from-blue-400 to-yellow-400 opacity-10 blur-3xl"></div>
                <h2 class="text-2xl font-bold text-white mb-4 relative z-10">Ingin Menjadi Bagian dari Perubahan?</h2>
                <p class="text-slate-400 text-sm mb-8 relative z-10">Kami selalu mencari orang-orang hebat yang memiliki semangat tinggi untuk memajukan pendidikan.</p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-[#F78F21] text-white rounded-2xl font-bold shadow-xl shadow-orange-900/20 hover:scale-105 transition-transform">
                    Bergabunglah dengan Kami
                </a>
            </div>
        </div>
    </section>
</x-sub-layout>