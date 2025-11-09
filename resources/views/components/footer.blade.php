<!-- resources/views/components/footer.blade.php -->
<footer class="bg-gray-800 text-white pt-10 pb-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-between gap-8">
            <!-- Info Sekolah -->
            <div class="w-full md:w-1/3">
                <h3 class="text-xl font-bold mb-4">Tentang Sekolah</h3>
                <p class="text-gray-400 mb-2">Nama Sekolah Anda</p>
                <p class="text-gray-400 mb-2">Jalan Alamat Sekolah No. 123, Kota, Provinsi, Kode Pos</p>
                <p class="text-gray-400 mb-2">Telp: (021) 123456</p>
                <p class="text-gray-400">Email: info@sekolah.id</p>
            </div>

            <!-- Tautan Cepat -->
            <div class="w-full md:w-1/4">
                <h3 class="text-xl font-bold mb-4">Tautan</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('page', 'profil-sekolah') }}" class="text-gray-400 hover:text-white">Profil Sekolah</a></li>
                    <li><a href="{{ route('teachers') }}" class="text-gray-400 hover:text-white">Tenaga Pendidik</a></li>
                    <li><a href="{{ route('page', 'informasi-ppdb') }}" class="text-gray-400 hover:text-white">PPDB</a></li>
                    <li><a href="{{ route('gallery') }}" class="text-gray-400 hover:text-white">Galeri</a></li>
                </ul>
            </div>

            <!-- Sosial Media -->
            <div class="w-full md:w-1/4">
                <h3 class="text-xl font-bold mb-4">Sosial Media</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="..."></path></svg> <!-- Ganti dengan SVG Facebook -->
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="..."></path></svg> <!-- Ganti dengan SVG Instagram -->
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="..."></path></svg> <!-- Ganti dengan SVG YouTube -->
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-gray-700 my-6">

        <div class="text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Nama Sekolah. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>