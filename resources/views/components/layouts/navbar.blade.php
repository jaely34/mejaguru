<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16"> 
            
            <div class="shrink-0 flex items-center">
                <a href="/" class="flex items-center">
                    <img src="{{ asset('images/logo-ikon.png') }}" alt="Logo" class="h-8 w-auto">
                    
                    <img src="{{ asset('images/MEJA.png') }}" alt="Meja Guru" class="h-7 w-auto">
                </a>
            </div>

            <div class="hidden md:flex space-x-8 items-center">
                <a href="/" class="text-sm text-gray-500 hover:text-[#F78F21] font-medium transition">Beranda</a>
                <a href="#" class="text-sm text-gray-500 hover:text-[#F78F21] font-medium transition">Data Siswa</a>
                <a href="#" class="text-sm text-gray-500 hover:text-[#F78F21] font-medium transition">Administrasi</a>
                <a href="/about" class="text-sm text-gray-500 hover:text-[#F78F21] font-medium transition">Tentang Kami</a>
            </div>

            <div class="hidden md:flex items-center">
                <a href="/login" class="border-[1.5px] border-gray-200 text-gray-700 px-5 py-1.5 rounded-lg text-sm font-semibold hover:bg-gray-50">
                    Mulai Kelola
                </a>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="open = !open" class="text-gray-500 hover:text-[#F78F21] focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         class="md:hidden bg-white border-t border-gray-100">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="#" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-[#F78F21] hover:bg-gray-50 rounded-md">Daftar Kelas</a>
            <a href="#" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-[#F78F21] hover:bg-gray-50 rounded-md">Data Siswa</a>
            <a href="#" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-[#F78F21] hover:bg-gray-50 rounded-md">Administrasi</a>
            <a href="/about" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-[#F78F21] hover:bg-gray-50 rounded-md">Tentang Kami</a>
            <div class="pt-4 pb-1 border-t border-gray-100">
                <a href="#" class="block w-full text-center bg-[#F78F21] text-white px-4 py-2 rounded-lg font-semibold">Mulai Kelola</a>
            </div>
        </div>
    </div>
</nav>