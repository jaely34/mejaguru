<x-sub-layout>
    <section class="relative bg-white py-16 overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50/40 rounded-full blur-3xl opacity-50 translate-x-1/3 -translate-y-1/3"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-50/50 rounded-full blur-3xl opacity-50 -translate-x-1/2 translate-y-1/2"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div class="space-y-8">
                    <div>
                        <span class="inline-block px-4 py-2 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-[0.2em] rounded-full mb-4">
                            Dukung Pendidikan
                        </span>
                        <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-[1.1]">
                            Satu Kontribusi <br>
                            Untuk Ribuan <span class="text-[#F78F21]">Guru.</span>
                        </h1>
                        <p class="mt-6 text-slate-500 text-lg leading-relaxed max-w-md">
                            Donasi Anda membantu kami menyediakan infrastruktur digital gratis bagi guru-guru di pelosok Indonesia agar mereka bisa mengajar lebih baik.
                        </p>
                    </div>

                    <div class="flex gap-10 border-t border-slate-100 pt-8">
                        <div>
                            <p class="text-2xl font-black text-slate-900">500+</p>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Sekolah Terbantu</p>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">10rb+</p>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Guru Aktif</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-teal-500">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <p class="text-xs font-bold text-slate-600 uppercase tracking-tight">100% Donasi disalurkan untuk pengembangan sistem</p>
                    </div>
                </div>

                <div class="bg-white p-8 md:p-10 rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-slate-50 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-tr from-blue-400 to-yellow-400 opacity-10 blur-2xl"></div>

                    <h3 class="text-xl font-black text-slate-900 mb-6">Pilih Nominal Donasi</h3>

                    <form action="#" class="space-y-6">
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer group">
                                <input type="radio" name="amount" class="peer sr-only" checked>
                                <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-center transition-all peer-checked:border-[#F78F21] peer-checked:bg-orange-50 group-hover:bg-slate-100">
                                    <span class="text-sm font-black text-slate-900">Rp 25.000</span>
                                </div>
                            </label>
                            <label class="cursor-pointer group">
                                <input type="radio" name="amount" class="peer sr-only">
                                <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-center transition-all peer-checked:border-[#F78F21] peer-checked:bg-orange-50 group-hover:bg-slate-100">
                                    <span class="text-sm font-black text-slate-900">Rp 50.000</span>
                                </div>
                            </label>
                            <label class="cursor-pointer group">
                                <input type="radio" name="amount" class="peer sr-only">
                                <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-center transition-all peer-checked:border-[#F78F21] peer-checked:bg-orange-50 group-hover:bg-slate-100">
                                    <span class="text-sm font-black text-slate-900">Rp 100.000</span>
                                </div>
                            </label>
                            <label class="cursor-pointer group">
                                <input type="radio" name="amount" class="peer sr-only">
                                <div class="py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-center transition-all peer-checked:border-[#F78F21] peer-checked:bg-orange-50 group-hover:bg-slate-100">
                                    <span class="text-sm font-black text-slate-900 text-slate-400 italic">Custom</span>
                                </div>
                            </label>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Donatur (Opsional)</label>
                                <input type="text" placeholder="Hamba Allah / Nama Anda" 
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium">
                            </div>
                            
                            <div class="p-4 bg-slate-900 rounded-2xl">
                                <div class="flex items-center justify-between text-white">
                                    <span class="text-xs font-bold uppercase tracking-widest opacity-60">Metode Pembayaran</span>
                                    <span class="text-[10px] bg-white/20 px-2 py-1 rounded">Qris / Transfer</span>
                                </div>
                                <div class="flex items-center gap-3 mt-3">
                                    <div class="w-8 h-5 bg-white rounded-sm opacity-20"></div>
                                    <div class="w-8 h-5 bg-white rounded-sm opacity-20"></div>
                                    <div class="w-8 h-5 bg-white rounded-sm opacity-20"></div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-5 bg-[#F78F21] text-white rounded-[2rem] font-black text-sm shadow-2xl shadow-orange-200 hover:bg-orange-600 transition-all active:scale-95 flex items-center justify-center gap-2">
                            Lanjutkan Donasi
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</x-sub-layout>