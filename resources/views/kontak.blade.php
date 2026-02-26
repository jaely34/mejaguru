<x-sub-layout>
    <section class="relative bg-white py-16 overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-teal-50 rounded-full blur-3xl opacity-50 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-orange-50 rounded-full blur-3xl opacity-50 -translate-x-1/4 translate-y-1/4"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                
                <div class="space-y-8">
                    <div>
                        <span class="inline-block px-4 py-2 bg-orange-50 text-[#F78F21] text-xs font-bold uppercase tracking-widest rounded-full mb-4">
                            Hubungi Kami
                        </span>
                        <h1 class="text-4xl font-black text-slate-900 leading-tight">
                            Ada Pertanyaan? <br>
                            Kami Siap <span class="text-teal-500">Membantu.</span>
                        </h1>
                        <p class="mt-4 text-slate-500 max-w-sm">
                            Butuh bantuan teknis atau ingin bertanya seputar kemitraan sekolah? Jangan ragu untuk menyapa kami.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-5 group">
                            <div class="w-12 h-12 bg-white shadow-lg shadow-slate-100 rounded-2xl flex items-center justify-center text-[#F78F21] group-hover:bg-[#F78F21] group-hover:text-white transition-all">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">WhatsApp & Phone</p>
                                <p class="font-bold text-slate-900">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-5 group">
                            <div class="w-12 h-12 bg-white shadow-lg shadow-slate-100 rounded-2xl flex items-center justify-center text-teal-500 group-hover:bg-teal-500 group-hover:text-white transition-all">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Support</p>
                                <p class="font-bold text-slate-900">halo@mejaguru.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-900 rounded-[2rem] text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-tr from-blue-400 to-yellow-400 opacity-20 blur-2xl"></div>
                        <p class="text-xs text-slate-400 mb-1">Jam Operasional:</p>
                        <p class="text-sm font-medium">Senin - Jumat: 08.00 - 17.00 WIB</p>
                    </div>
                </div>

                <div class="bg-white p-8 sm:p-10 rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-50 relative">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-[radial-gradient(#e2e8f0_2px,transparent_1px)] [background-size:10px_10px]"></div>

                    <form action="#" class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                                <input type="text" placeholder="Bpk/Ibu Guru..." 
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Asal Sekolah</label>
                                <input type="text" placeholder="SDN 01 Jakarta..." 
                                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Pesan Anda</label>
                            <textarea rows="4" placeholder="Apa yang bisa kami bantu?" 
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-sm shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 flex items-center justify-center gap-2">
                            Kirim Pesan
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9-2-9-18-9 18 9 2zm0 0v-8" /></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</x-sub-layout>