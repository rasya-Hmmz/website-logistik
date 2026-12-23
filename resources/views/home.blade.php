@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 lg:py-40">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-medium mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    Pengiriman real-time & tracking lengkap
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6 leading-tight">
                    Solusi Logistik
                    <span class="text-brand">Terpercaya</span>
                    untuk Bisnis Anda
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 mb-8 max-w-xl leading-relaxed">
                    Kami menyediakan layanan pengiriman cepat, aman, dan terjangkau dengan teknologi tracking real-time. 
                    Lebih dari 10.000+ bisnis telah mempercayakan logistik mereka kepada kami.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-brand text-white rounded-lg text-base font-semibold hover:bg-brand-dark transition-colors text-center">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('services') }}" class="px-8 py-3.5 bg-white border border-slate-200 text-slate-700 rounded-lg text-base font-semibold hover:bg-slate-50 hover:border-slate-300 transition-colors text-center">
                        Lihat Layanan
                    </a>
                </div>
                <a href="{{ route('tracking') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-brand transition-colors mb-12">
                    Sudah punya nomor resi?
                    <span class="text-brand font-semibold">Lacak kiriman Anda</span>
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <!-- Stats -->
                <div class="grid grid-cols-2 gap-6 sm:gap-8">
                    <div>
                        <div class="text-3xl sm:text-4xl font-bold text-slate-900">10.000+</div>
                        <div class="text-sm text-slate-500">Klien Puas</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-bold text-slate-900">500+</div>
                        <div class="text-sm text-slate-500">Kota Tercakup</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-bold text-slate-900">99.9%</div>
                        <div class="text-sm text-slate-500">On-Time Delivery</div>
                    </div>
                    <div>
                        <div class="text-3xl sm:text-4xl font-bold text-slate-900">24/7</div>
                        <div class="text-sm text-slate-500">Dukungan Pelanggan</div>
                    </div>
                </div>
            </div>
            
            <!-- Illustration / Visual -->
            <div class="relative hidden lg:block">
                <div class="relative aspect-square max-w-lg mx-auto">
                    <svg class="w-full h-full" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Background circles -->
                        <circle cx="200" cy="200" r="180" stroke="#e0f2fe" stroke-width="2" fill="none"/>
                        <circle cx="200" cy="200" r="140" stroke="#bae6fd" stroke-width="1" fill="none"/>
                        <circle cx="200" cy="200" r="100" stroke="#7dd3fc" stroke-width="1" fill="none" stroke-dasharray="10 10"/>
                        
                        <!-- Truck icon center -->
                        <g transform="translate(150, 160) scale(1.5)">
                            <rect x="0" y="20" width="60" height="25" rx="3" fill="#0ea5e9"/>
                            <rect x="55" y="10" width="25" height="35" rx="3" fill="#0ea5e9"/>
                            <circle cx="15" cy="50" r="8" fill="#1e293b"/>
                            <circle cx="55" cy="50" r="8" fill="#1e293b"/>
                            <rect x="20" y="35" width="20" height="10" rx="2" fill="#38bdf8"/>
                        </g>
                        
                        <!-- Route points -->
                        <g fill="#0ea5e9">
                            <circle cx="80" cy="100" r="6">
                                <animate attributeName="opacity" values="1;0.3;1" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="150" cy="50" r="6">
                                <animate attributeName="opacity" values="0.3;1;0.3" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="280" cy="120" r="6">
                                <animate attributeName="opacity" values="0.5;1;0.5" dur="2.5s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="330" cy="200" r="6">
                                <animate attributeName="opacity" values="1;0.4;1" dur="1.8s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="300" cy="300" r="6">
                                <animate attributeName="opacity" values="0.4;1;0.4" dur="2.2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="200" cy="340" r="6">
                                <animate attributeName="opacity" values="0.6;1;0.6" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="90" cy="300" r="6">
                                <animate attributeName="opacity" values="1;0.5;1" dur="1.5s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="50" cy="200" r="6">
                                <animate attributeName="opacity" values="0.3;1;0.3" dur="2.3s" repeatCount="indefinite"/>
                            </circle>
                        </g>
                        
                        <!-- Route lines -->
                        <g stroke="#bae6fd" stroke-width="1.5" fill="none" stroke-dasharray="8 4">
                            <path d="M100 100 Q150 75 180 100"/>
                            <path d="M180 100 Q230 80 280 120"/>
                            <path d="M280 120 Q305 160 330 200"/>
                            <path d="M330 200 Q315 250 300 300"/>
                            <path d="M300 300 Q250 320 200 340"/>
                            <path d="M200 340 Q145 330 90 300"/>
                            <path d="M90 300 Q70 250 50 200"/>
                            <path d="M50 200 Q65 150 80 100"/>
                            <path d="M80 100 Q115 50 150 50"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Kenapa Memilih LogiTrans?</h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">Fitur-fitur unggulan yang membuat kami menjadi mitra logistik terpercaya ribuan bisnis</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => 'truck', 'title' => 'Pengiriman Cepat', 'desc' => 'Jangkauan 500+ kota dengan waktu tempuh tercepat di kelasnya.'],
                ['icon' => 'shield', 'title' => 'Keamanan Terjamin', 'desc' => 'Asuransi barang hingga 100% nilai kiriman dengan protokol keamanan ketat.'],
                ['icon' => 'map-pin', 'title' => 'Real-Time Tracking', 'desc' => 'Pantau kiriman Anda kapan saja dengan GPS live tracking dan notifikasi otomatis.'],
                ['icon' => 'credit-card', 'title' => 'Harga Transparan', 'desc' => 'Biaya jelas tanpa biaya tersembunyi. Kalkulator ongkir otomatis di dashboard.'],
            ] as $feature)
                <div class="p-6 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100 hover:border-slate-200 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-lg bg-brand/10 text-brand flex items-center justify-center mb-4 group-hover:bg-brand group-hover:text-white transition-all">
                        @if($feature['icon'] === 'truck')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H3a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        @elseif($feature['icon'] === 'shield')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @elseif($feature['icon'] === 'map-pin')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        @elseif($feature['icon'] === 'credit-card')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-2">Layanan Unggulan</h2>
                <p class="text-slate-600">Solusi pengiriman yang disesuaikan dengan kebutuhan bisnis Anda</p>
            </div>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-brand font-semibold hover:text-brand-dark transition-colors">
                Lihat Semua Layanan
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['title' => 'Pengiriman Kilat', 'desc' => 'Pengiriman same-day dan next-day untuk kebutuhan mendesak. Cocok untuk dokumen, sample, dan barang nilai tinggi.', 'price' => 'Mulai Rp 25.000', 'icon' => 'bolt'],
                ['title' => 'Logistik E-Commerce', 'desc' => 'Integrasi API dengan marketplace & platform e-commerce. Pickup otomatis, label printing, & COD support.', 'price' => 'Mulai Rp 8.000/kg', 'icon' => 'shopping-bag'],
                ['title' => 'Kargo & Internasional', 'desc' => 'Pengiriman barang berat/besar volume & ke luar negeri. Customs clearance, door-to-door service.', 'price' => 'Kustom Quote', 'icon' => 'globe'],
            ] as $service)
                <div class="bg-white rounded-xl p-6 border border-slate-100 hover:border-brand/50 hover:shadow-lg transition-all duration-300">
                    <div class="w-12 h-12 rounded-lg bg-brand/10 text-brand flex items-center justify-center mb-4">
                        @if($service['icon'] === 'bolt')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        @elseif($service['icon'] === 'shopping-bag')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @elseif($service['icon'] === 'globe')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $service['title'] }}</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed">{{ $service['desc'] }}</p>
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <span class="text-brand font-bold text-lg">{{ $service['price'] }}</span>
                        <a href="{{ route('contact') }}" class="text-sm font-medium text-brand hover:text-brand-dark transition-colors">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials / Trust Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Dipercaya Oleh Ribuan Bisnis</h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">Lihat apa kata pelanggan kami tentang pengalaman menggunakan LogiTrans</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['name' => 'Budi Santoso', 'role' => 'CEO, TechStore.id', 'content' => 'LogiTrans mengubah cara kami mengelola pengiriman. API mereka seamless integrate dengan platform kami, dan tim support responsif 24/7.', 'avatar' => 'BS'],
                ['name' => 'Siti Rahayu', 'role' => 'Owner, FashionKita', 'content' => 'Sebagai UMKM fashion, ongkir murah & tracking real-time sangat membantu. Pelanggan kami puas karena paket selalu tepat waktu.', 'avatar' => 'SR'],
                ['name' => 'Ahmad Wijaya', 'role' => 'Logistics Manager, GlobalTrade', 'content' => 'Untuk volume besar & internasional, LogiTrans paling reliable. Customs clearance lancar, harga kompetitif, dan reporting detail.', 'avatar' => 'AW'],
            ] as $testimonial)
                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 hover:border-slate-200 transition-colors">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-brand/10 text-brand flex items-center justify-center font-semibold">{{ $testimonial['avatar'] }}</div>
                        <div>
                            <div class="font-semibold text-slate-900">{{ $testimonial['name'] }}</div>
                            <div class="text-sm text-slate-500">{{ $testimonial['role'] }}</div>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed">"{{ $testimonial['content'] }}"</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Siap Mengoptimalkan Logistik Bisnis Anda?</h2>
        <p class="text-lg text-slate-300 mb-8 max-w-2xl mx-auto">Gabung 10.000+ bisnis yang sudah mempercayakan pengiriman mereka ke LogiTrans. Mulai gratis hari ini.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-brand text-white rounded-lg text-base font-semibold hover:bg-brand-dark transition-colors">
                Mulai Gratis
            </a>
            <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-slate-800 border border-slate-700 text-white rounded-lg text-base font-semibold hover:bg-slate-700 transition-colors">
                Hubungi Sales
            </a>
        </div>
    </div>
</section>
@endsection
