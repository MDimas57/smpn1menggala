<!-- resources/views/components/header.blade.php -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <nav class="container mx-auto px-4 py-4 flex justify-between items-center" x-data="{ open: false }">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-2xl font-bold text-primary">
            Logo Sekolah
        </a>

        <!-- Tombol Hamburger (Mobile) -->
        <button @click="open = !open" class="md:hidden text-gray-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>

        <!-- Menu Utama (Desktop) -->
        <ul class="hidden md:flex items-center space-x-6">
            <li><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a></li>
            
            <!-- Dropdown Profil -->
            <li class="relative" x-data="{ dropdownOpen: false }">
                <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="hover:text-primary flex items-center">
                    Profil <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
                <div x-show="dropdownOpen" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                    <a href="{{ route('page', 'kata-sambutan') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kata Sambutan</a>
                    <a href="{{ route('page', 'profil-sekolah') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Sekolah</a>
                    <a href="{{ route('page', 'struktur-organisasi') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Struktur Organisasi</a>
                </div>
            </li>
            
            <li><a href="{{ route('teachers') }}" class="hover:text-primary">Tenaga Pendidik</a></li>
            <li><a href="{{ route('gallery') }}" class="hover:text-primary">Galeri</a></li>
            <li><a href="{{ route('page', 'informasi-ppdb') }}" class="hover:text-primary">PPDB</a></li>
            <li><a href="{{ route('page', 'informasi-terkini') }}" class="hover:text-primary">Informasi</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-primary">Kontak Kami</a></li>
            <li><a href="#" target="_blank" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-opacity-80">E-Parent</a></li>
        </ul>
    </nav>

    <!-- Menu Mobile -->
    <div x-show="open" x-transition class="md:hidden bg-white shadow-lg">
        <ul class="flex flex-col p-4 space-y-2">
            <li><a href="{{ route('home') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">Beranda</a></li>
            
            <!-- Dropdown Profil Mobile -->
            <li x-data="{ dropdownOpen: false }">
                <button @click="dropdownOpen = !dropdownOpen" class="w-full text-left flex justify-between items-center px-2 py-1 hover:bg-gray-100 rounded">
                    Profil <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
                <div x-show="dropdownOpen" x-transition class="pl-4 mt-1 space-y-1">
                    <a href="{{ route('page', 'kata-sambutan') }}" class="block px-2 py-1 text-sm text-gray-700 hover:bg-gray-100 rounded">Kata Sambutan</a>
                    <a href="{{ route('page', 'profil-sekolah') }}" class="block px-2 py-1 text-sm text-gray-700 hover:bg-gray-100 rounded">Profil Sekolah</a>
                    <a href="{{ route('page', 'struktur-organisasi') }}" class="block px-2 py-1 text-sm text-gray-700 hover:bg-gray-100 rounded">Struktur Organisasi</a>
                </div>
            </li>
            
            <li><a href="{{ route('teachers') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">Tenaga Pendidik</a></li>
            <li><a href="{{ route('gallery') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">Galeri</a></li>
            <li><a href="{{ route('page', 'informasi-ppdb') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">PPDB</a></li>
            <li><a href="{{ route('page', 'informasi-terkini') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">Informasi</a></li>
            <li><a href="{{ route('contact') }}" class="block px-2 py-1 hover:bg-gray-100 rounded">Kontak Kami</a></li>
            <li><a href="#" target="_blank" class="block bg-primary text-white text-center px-4 py-2 rounded-md hover:bg-opacity-80 mt-2">E-Parent</a></li>
        </ul>
    </div>
</header>