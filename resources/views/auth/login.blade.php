<x-sub-layout>
    <section class="min-h-screen flex items-center justify-center bg-slate-50/50 py-10 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-orange-50 rounded-full blur-3xl opacity-60 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-125 h-125 bg-teal-50 rounded-full blur-3xl opacity-60 translate-x-1/4 translate-y-1/4"></div>

        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 overflow-hidden relative z-10 border border-white">
            
            <div class="relative hidden lg:flex flex-col justify-between p-12 bg-[#f0f9f9] overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-linear-to-tr from-blue-200 to-yellow-100 opacity-40 blur-3xl"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-12">
                        <img src="{{ asset('images/logo-ikon.png') }}" alt="Logo" class="w-10 h-10">
                        <span class="text-2xl font-black tracking-tight text-slate-900">Meja<span class="text-[#F78F21]">Guru</span></span>
                    </div>

                    <h2 class="text-4xl font-black leading-tight mb-6 text-slate-900">
                        Selamat Datang <br>
                        Kembali, <span class="text-teal-600">Pahlawan!</span>
                    </h2>
                    <p class="text-slate-600 leading-relaxed max-w-xs font-medium">
                        Siap untuk merapikan administrasi dan fokus memberikan ilmu hari ini?
                    </p>
                </div>

                <div class="relative z-10">
                    <div class="p-6 bg-white/60 rounded-3xl border border-white backdrop-blur-sm shadow-sm">
                        <p class="text-sm italic text-slate-500 font-medium">"Waktu adalah aset berharga guru. Kami hadir untuk menjaganya."</p>
                    </div>
                </div>

                <div class="absolute -bottom-10 -left-10 w-40 h-40 border-4 border-teal-100 rounded-full"></div>
            </div>

            <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
                <div class="mb-10 text-center lg:text-left">
                    <h3 class="text-2xl font-black text-slate-900 mb-2">Masuk ke Panel Kelola</h3>
                    <p class="text-sm text-slate-500 font-medium">Gunakan akun Meja Guru yang sudah terdaftar.</p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-teal-50 text-teal-600 rounded-2xl text-xs font-bold border border-teal-100">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email Anda" 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('email') @enderror">
                        @error('email')
                            <p class="text-[10px] text-red-500 mt-2 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex justify-between mb-2 ml-1">
                            <label class="text-xs font-bold text-slate-700 uppercase tracking-widest">Kata Sandi</label>
                            <a href="#" class="text-[10px] font-bold text-[#F78F21] hover:underline uppercase tracking-wider">Lupa Sandi?</a>
                        </div>
                        <input type="password" name="password" required placeholder="Masukkan kata sandi Anda" 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-[#F78F21] outline-none transition-all text-sm font-medium @error('password') @enderror">
                        @error('password')
                            <p class="text-[10px] text-red-500 mt-2 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 ml-1">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-[#F78F21] focus:ring-[#F78F21]">
                        <label for="remember" class="text-xs font-semibold text-slate-500 cursor-pointer">Ingat akun saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-sm shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95 flex items-center justify-center gap-2">
                        Masuk Sekarang
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </button>
                </form>

                <div class="mt-10 text-center">
                    <p class="text-xs text-slate-400 font-medium">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-[#F78F21] font-bold hover:underline">Daftar Sekarang</a>
                    </p>
                </div>
            </div>

        </div>
    </section>
</x-sub-layout>