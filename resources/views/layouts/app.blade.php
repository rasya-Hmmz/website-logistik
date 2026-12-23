<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - {{ config('app.name', 'LogiTrans') }}</title>
    <meta name="description" content="@yield('meta_description', 'LogiTrans — solusi logistik terpercaya untuk bisnis Anda. Pengiriman cepat, aman, dan terjangkau dengan pelacakan real-time.')">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'LogiTrans') }}">
    <meta property="og:title" content="@yield('title', 'Beranda') - {{ config('app.name', 'LogiTrans') }}">
    <meta property="og:description" content="@yield('meta_description', 'LogiTrans — solusi logistik terpercaya untuk bisnis Anda. Pengiriman cepat, aman, dan terjangkau dengan pelacakan real-time.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-[#0f172a] antialiased min-h-screen flex flex-col">
    @php
        $navClass = fn (string $route) => 'text-sm font-medium transition-colors '
            . (request()->routeIs($route) ? 'text-brand' : 'text-slate-600 hover:text-brand');
    @endphp

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-slate-900 hover:text-brand transition-colors">
                    <svg class="w-8 h-8 text-brand" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.59 13.41l-7.17-7.17a2 2 0 0 0-2.83 0L3.41 13.41a2 2 0 0 0 0 2.83l7.17 7.17a2 2 0 0 0 2.83 0l7.17-7.17a2 2 0 0 0 0-2.83zM12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10zm0-2a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>
                    </svg>
                    <span class="text-xl font-bold tracking-tight">LogiTrans</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="{{ $navClass('home') }}">Beranda</a>
                    <a href="{{ route('about') }}" class="{{ $navClass('about') }}">Tentang</a>
                    <a href="{{ route('services') }}" class="{{ $navClass('services') }}">Layanan</a>
                    <a href="{{ route('tracking') }}" class="{{ $navClass('tracking') }}">Cek Resi</a>
                    <a href="{{ route('contact') }}" class="{{ $navClass('contact') }}">Kontak</a>
                    <a href="{{ route('contact') }}" class="px-4 py-2 bg-brand text-white rounded-lg text-sm font-medium hover:bg-brand-dark transition-colors">Mulai Sekarang</a>
                </div>

                <!-- Mobile Menu Button -->
                <button type="button" id="mobile-menu-button"
                    class="md:hidden p-2 text-slate-600 hover:text-brand"
                    aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand transition-colors">Beranda</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand transition-colors">Tentang</a>
                <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand transition-colors">Layanan</a>
                <a href="{{ route('tracking') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand transition-colors">Cek Resi</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand transition-colors">Kontak</a>
                <a href="{{ route('contact') }}" class="block mt-2 px-4 py-2.5 bg-brand text-white rounded-lg text-sm font-medium hover:bg-brand-dark transition-colors text-center">Mulai Sekarang</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-white">
                        <svg class="w-8 h-8 text-brand" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.59 13.41l-7.17-7.17a2 2 0 0 0-2.83 0L3.41 13.41a2 2 0 0 0 0 2.83l7.17 7.17a2 2 0 0 0 2.83 0l7.17-7.17a2 2 0 0 0 0-2.83zM12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10zm0-2a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/>
                        </svg>
                        <span class="text-xl font-bold tracking-tight">LogiTrans</span>
                    </a>
                    <p class="mt-4 text-sm text-slate-400">Solusi logistik terpercaya untuk bisnis Anda. Cepat, aman, dan terjangkau.</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Layanan</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ route('services') }}" class="hover:text-brand transition-colors">Pengiriman Kilat</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand transition-colors">Logistik E-Commerce</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand transition-colors">Kargo Besar</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand transition-colors">Internasional</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Perusahaan</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-brand transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('tracking') }}" class="hover:text-brand transition-colors">Cek Resi</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-brand transition-colors">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Kontak</h3>
                    <ul class="mt-4 space-y-2 text-sm text-slate-400">
                        <li>Jl. Logistik No. 123, Jakarta</li>
                        <li>+62 21 1234 5678</li>
                        <li>info@logitrans.id</li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-slate-800 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} LogiTrans. Semua hak dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
