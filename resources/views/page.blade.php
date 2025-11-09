@extends('layouts.app')

@section('title', $page->title ?? $post->title)

@section('content')
<div class="flex flex-wrap md:flex-nowrap gap-8">

    <!-- Konten Utama -->
    <div class="w-full {{ $sidebar ?? $relatedPosts ?? false ? 'md:w-2/3' : 'w-full' }}">
        <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
            
            @if(isset($page))
                <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $page->title }}</h1>
                
                @if($page->getFirstMediaUrl('page_image'))
                    <img src="{{ $page->getFirstMediaUrl('page_image') }}" alt="{{ $page->title }}" class="w-full h-auto rounded-lg mb-6">
                @endif

                <!-- Konten dari Rich Editor -->
                <div class="prose max-w-none">
                    {!! $page->content !!}
                </div>
            
            @elseif(isset($post))
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $post->title }}</h1>
                <p class="text-gray-500 mb-4">Dipublikasikan pada: {{ $post->published_at->format('d M Y') }}</p>
                
                @if($post->getFirstMediaUrl('post_thumbnail'))
                    <img src="{{ $post->getFirstMediaUrl('post_thumbnail') }}" alt="{{ $post->title }}" class="w-full h-auto rounded-lg mb-6">
                @endif

                <!-- Konten dari Rich Editor -->
                <div class="prose max-w-none">
                    {!! $post->content !!}
                </div>
            @endif

        </div>
    </div>

    <!-- Sidebar -->
    @if(isset($sidebar) && $sidebar)
        <aside class="w-full md:w-1/3">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                <h3 class="text-xl font-bold text-gray-800 mb-4">{{ $sidebar['title'] }}</h3>
                @if($sidebar['image'])
                    <img src="{{ $sidebar['image'] }}" alt="{{ $sidebar['title'] }}" class="w-full rounded-lg mb-4">
                @endif
                <p class="text-gray-600">
                    {!! nl2br(e($sidebar['description'])) !!}
                </p>
            </div>
        </aside>
    @endif

    <!-- Sidebar Berita Terkait (Hanya di Halaman Berita) -->
    @if(isset($relatedPosts))
        <aside class="w-full md:w-1/3">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Berita Terkait</h3>
                <ul class="space-y-4">
                    @forelse($relatedPosts as $related)
                        <li>
                            <a href="{{ route('post.detail', $related->slug) }}" class="flex items-center gap-4 group">
                                <img src="{{ $related->getFirstMediaUrl('post_thumbnail') }}" alt="{{ $related->title }}" class="w-20 h-20 object-cover rounded-md flex-shrink-0">
                                <div>
                                    <h4 class="font-semibold text-gray-700 group-hover:text-primary">{{ $related->title }}</h4>
                                    <span class="text-sm text-gray-500">{{ $related->published_at->format('d M Y') }}</span>
                                </div>
                            </a>
                        </li>
                    @empty
                        <p class="text-gray-600">Tidak ada berita terkait.</p>
                    @endforelse
                </ul>
            </div>
        </aside>
    @endif

</div>
@endsection