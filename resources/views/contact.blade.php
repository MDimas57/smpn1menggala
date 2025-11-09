@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
    <div class="flex flex-wrap md:flex-nowrap gap-8">
        <!-- Form Kontak -->
        <div class="w-full md:w-2/3">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Hubungi Kami</h1>
            <p class="text-gray-600 mb-6">Kami senang mendengar dari Anda. Silakan isi formulir di bawah untuk mengirimkan kritik, saran, atau pertanyaan.</p>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="bg-white p-6 md:p-8 rounded-lg shadow-md">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary @error('name') border-red-500 @enderror" required>
                        @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary @error('email') border-red-500 @enderror" required>
                         @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mb-6">
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary @error('subject') border-red-500 @enderror" required>
                     @error('subject') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="mb-6">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                    <textarea name="message" id="message" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary @error('message') border-red-500 @enderror" required>{{ old('message') }}</textarea>
                     @error('message') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <button type="submit" class="w-full bg-primary text-white px-6 py-3 rounded-md font-medium hover:bg-opacity-80 transition-colors">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Kontak & Peta -->
        <aside class="w-full md:w-1/3">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Kontak</h3>
                <p class="text-gray-600 mb-2"><strong>Alamat:</strong><br>Jalan Alamat Sekolah No. 123, Kota, Provinsi, Kode Pos</p>
                <p class="text-gray-600 mb-2"><strong>Telepon:</strong><br>(021) 123456</p>
                <p class="text-gray-600 mb-4"><strong>Email:</strong><br>info@sekolah.id</p>
                
                <h3 class="text-xl font-bold text-gray-800 mb-4 mt-6">Lokasi Kami</h3>
                <div class="w-full h-64 rounded-lg overflow-hidden">
                    <!-- Ganti dengan Google Maps Embed Anda -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260389235!2d106.819561314769!3d-6.19474139551468!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1612345678901!5m2!1sen!2sid" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </aside>
    </div>
@endsection