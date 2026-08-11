<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{--
        Meta judul/deskripsi/Open Graph/JSON-LD dibangun oleh artesaos/seotools.
        Controller memanggil SEOMeta::setTitle(), OpenGraph::setDescription(), dst
        sebelum view dirender; halaman yang tidak memanggilnya jatuh ke default
        di config/seotools.php.
    --}}
    {!! SEO::generate() !!}

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,500;0,600;0,700;0,800;1,600&family=Inter+Tight:ital,wght@0,400;0,500;0,600;0,700;1,500&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="w-full overflow-x-hidden bg-white font-sans text-ink antialiased">

    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded-pill focus:bg-hutan-800 focus:px-5 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lompat ke konten
    </a>

    @include('partials.navbar')

    {{-- pt-16: kompensasi navbar fixed (h-16) yang menimpa konten, lihat partials.navbar --}}
    <main id="konten" class="pt-16">
        @yield('content')
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>
