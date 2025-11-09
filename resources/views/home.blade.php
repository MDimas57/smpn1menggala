@extends('layouts.app')

@section('title', 'Beranda - Website Sekolah')

@section('content')
    <!-- Section Banner -->
    <section class="mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Selamat Datang</h2>
        @if($banners->count() > 0)
            <div class="relative w-full max-w-4xl mx-auto overflow-hidden rounded-lg shadow-lg" x-data="{ activeSlide: 0, slides: {{ $banners->count() }} }">
                <!-- Slides -->
                @foreach($banners as $index => $banner)
                    <div x-show="activeSlide === {{ $index }}" class="duration-500 ease-in-out">
                        <img src="{{ $banner->getFirstMediaUrl('banner_image') }}" alt="{{ $banner->title }}" class="w-full h-64 md:h-96 object-cover">
                        <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-black/70 to-transparent text-white">
                            <h3 class="text-2xl font-bold">{{ $banner->title }}</h3>
                            <p class="text-sm">{{ $banner->description }}</p>
                            @if($banner->link_url)
                                <a href="{{ $banner->link_url }}" class="mt-2 inline-block bg-primary px-4 py-2 rounded text-sm font-medium">Selengkapnya</a>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Controls -->
                <button @click="activeSlide = (activeSlide - 1 + slides) % slides" class="absolute left-0 top-1/2 -translate-y-1/2 p-2 bg-white/50 rounded-full ml-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="activeSlide = (activeSlide + 1) % slides" class="absolute right-0 top-1/2 -translate-y-1/2 p-2 bg-white/50 rounded-full mr-2">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        @endif
    </section>

    <!-- Section Berita Terbaru -->
    <section class="mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Berita Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <div class="bg-white rounded-lg shadow-md overflow-hidden transition-shadow duration-300 hover:shadow-xl">
                    <a href="{{ route('post.detail', $post->slug) }}">
                        <img class="w-full h-48 object-cover" src="{{ $post->getFirstMediaUrl('post_thumbnail') }}" alt="{{ $post->title }}">
                    </a>
                    <div class="p-6">
                        <span class="text-sm text-gray-500">{{ $post->published_at->format('d M Y') }}</span>
                        <h3 class="text-xl font-bold text-gray-800 mt-2 mb-2 h-14 overflow-hidden">
                            <a href="{{ route('post.detail', $post->slug) }}" class="hover:text-primary">{{ $post->title }}</a>
                        </h3>
                        <a href="{{ route('post.detail', $post->slug) }}" class="text-primary font-medium">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 col-span-3 text-center">Belum ada berita.</p>
            @endforelse
        </div>
    </section>

    <!-- Section Tenaga Pendidik -->
    <section>
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tenaga Pendidik</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($teachers as $teacher)
                <div class="bg-white rounded-lg shadow-md p-6 text-center transition-transform duration-300 hover:scale-105">
                    <img class="w-32 h-32 rounded-full mx-auto mb-4 object-cover" src="{{ $teacher->getFirstMediaUrl('teacher_photo') }}" alt="{{ $teacher->name }}">
                    <h4 class="text-xl font-bold text-gray-800">{{ $teacher->name }}</h4>
                    <p class="text-gray-600">{{ $teacher->position }}</p>
                </div>
            @empty
                <p class="text-gray-600 col-span-4 text-center">Belum ada data tenaga pendidik.</p>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('teachers') }}" class="bg-primary text-white px-6 py-3 rounded-md font-medium hover:bg-opacity-80">Lihat Semua Guru</a>
        </div>
    </section>
@endsection