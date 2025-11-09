@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Galeri Kegiatan</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if($gallery->type == 'photo')
                    <!-- Tampilkan foto pertama sebagai thumbnail -->
                    <img src="{{ $gallery->getFirstMediaUrl('gallery_photos') }}" alt="{{ $gallery->title }}" class="w-full h-56 object-cover">
                @else
                    <!-- Tampilkan embed video youtube -->
                    <div class="w-full h-56">
                        <iframe class="w-full h-full" src="{{ $gallery->embed_url }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800">{{ $gallery->title }}</h3>
                    <span class="text-sm text-white px-2 py-0.5 rounded {{ $gallery->type == 'photo' ? 'bg-green-500' : 'bg-red-500' }}">{{ $gallery->type }}</span>
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-full text-center">Belum ada data galeri.</p>
        @endforelse
    </div>
@endsection