<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription ?? 'SMK Al-Amien Kediri - Sekolah Menengah Kejuruan terbaik di Kediri' }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}SMK Al-Amien Kediri</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

</head>
<body class="font-sans antialiased text-gray-800 bg-white overflow-x-hidden w-full">
    @include('partials.navbar')
    <main>
         @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
