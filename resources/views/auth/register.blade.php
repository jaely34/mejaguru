<x-sub-layout>
    <section class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-blue-100/50 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-100/40 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>

        <div class="max-w-md w-full relative z-10">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-3xl shadow-xl shadow-slate-200 mb-6 group hover:scale-110 transition-transform duration-300">
                    <img src="{{ asset('images/logo-ikon.png') }}" alt="Logo Meja Guru" class="w-10 h-10 object-contain">
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Daftar Akun Baru</h2>
                <p class="text-slate-500 text-sm mt-2 font-medium">Bergabunglah dengan komunitas pengajar Indonesia.</p>
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-slate-50">
                <form action="{{ route('register') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso, S.Pd" required autofocus
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('name') @enderror">
                        @error('name') <p class="text-[10px] text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('email') @enderror">
                        @error('email') <p class="text-[10px] text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                            <input type="password" name="password" required 
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('password') @enderror">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi</label>
                            <input type="password" name="password_confirmation" required 
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium">
                        </div>
                        @error('password') <p class="col-span-full text-[10px] text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-5 bg-slate-900 text-white rounded-4xl font-black text-sm shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 flex items-center justify-center gap-3 group">
                            <span>Daftar Sekarang</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-400 font-medium">
                        Sudah punya akun Meja Guru? <a href="{{ route('login') }}" class="text-[#F78F21] font-bold hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="/" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest hover:text-slate-900 transition-colors">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
</x-sub-layout>