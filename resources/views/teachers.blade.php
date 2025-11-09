@extends('layouts.app')

@section('title', 'Tenaga Pendidik')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Tenaga Pendidik</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($teachers as $teacher)
            <div class="bg-white rounded-lg shadow-md p-6 text-center transition-transform duration-300 hover:scale-105 hover:shadow-lg">
                <img class="w-32 h-32 rounded-full mx-auto mb-4 object-cover" src="{{ $teacher->getFirstMediaUrl('teacher_photo') }}" alt="{{ $teacher->name }}">
                <h4 class="text-xl font-bold text-gray-800">{{ $teacher->name }}</h4>
                <p class="text-primary font-medium">{{ $teacher->position }}</p>
                
                <!-- Info Tambahan (Contoh) -->
                <div class="text-left text-sm text-gray-600 mt-4 border-t pt-4">
                    <p><strong>NIK:</strong> {{ $teacher->nik ?? '-' }}</p>
                    <p><strong>GTK:</strong> {{ $teacher->gtk_type ?? '-' }}</p>
                    <p><strong>Gender:</strong> {{ $teacher->gender ?? '-' }}</p>
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-full text-center">Belum ada data tenaga pendidik.</p>
        @endforelse
    </div>
@endsection