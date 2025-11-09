<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Sekolah')</title>
    <!-- Tailwind CSS -->
    @vite('resources/css/app.css')
    <!-- Alpine.js (untuk dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-light font-sans antialiased">

    <!-- Header -->
    <x-header />

    <!-- Konten Utama -->
    <main class="container mx-auto px-4 py-8 min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

</body>
</html>