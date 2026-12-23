@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<!-- Hero -->
<section class="relative bg-gradient-to-b from-slate-50 to-white pt-32 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-medium mb-6">
                Layanan Kami
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6">
                Solusi logistik end-to-end untuk setiap kebutuhan
            </h1>
            <p class="text-lg text-slate-600 leading-relaxed">
                Dari pengiriman reguler hingga manajemen rantai pasok kompleks, kami menyediakan layanan yang dapat disesuaikan dengan skala bisnis Anda.
            </p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $services = [
                    [
                        'title' => 'Pengiriman Reguler',
                        'desc' => 'Layanan pengiriman darat, laut, dan udara dengan jadwal tetap dan harga kompetitif ke seluruh Indonesia.',
                        'features' => ['Estimasi 2-5 hari kerja', 'Asuransi pengiriman', 'Tracking real-time'],
                        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                    [
                        'title' => 'Express Delivery',
                        'desc' => 'Pengiriman same-day dan next-day untuk dokumen dan paket urgent dengan prioritas penanganan tertinggi.',
                        'features' => ['Same-day & next-day', 'Dedicated courier', 'Proof of delivery'],
                        'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                    ],
                    [
                        'title' => 'Warehousing',
                        'desc' => 'Penyimpanan barang di gudang strategis kami dengan sistem inventory management terintegrasi.',
                        'features' => ['Gudang ber-AC & CCTV 24/7', 'Inventory management system', 'Pick & pack service'],
                        'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                    ],
                    [
                        'title' => 'Supply Chain Management',
                        'desc' => 'Pengelolaan rantai pasok menyeluruh dari supplier hingga end-customer dengan optimasi biaya dan waktu.',
                        'features' => ['End-to-end visibility', 'Demand forecasting', 'Vendor management'],
                        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    ],
                    [
                        'title' => 'Cross-Border Logistics',
                        'desc' => 'Layanan ekspor-impor dengan penanganan dokumen bea cukai dan jaringan partner global.',
                        'features' => ['Customs clearance', 'Dokumen lengkap', 'Jaringan 40+ negara'],
                        'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    [
                        'title' => 'Last-Mile Delivery',
                        'desc' => 'Solusi pengiriman tahap akhir untuk e-commerce dan retail dengan jangkauan hingga ke pelosok.',
                        'features' => ['COD support', 'Flexible rescheduling', 'Photo proof delivery'],
                        'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                    ],
                ];
            @endphp
            @foreach ($services as $s)
                <div class="group p-8 rounded-2xl border border-slate-200 hover:border-slate-300 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-6 group-hover:bg-blue-100 transition-colors">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-3">{{ $s['title'] }}</h3>
                    <p class="text-slate-600 mb-5 leading-relaxed">{{ $s['desc'] }}</p>
                    <ul class="space-y-2">
                        @foreach ($s['features'] as $f)
                            <li class="flex items-center gap-2 text-sm text-slate-500">
                                <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $f }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Process -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Cara Kami Bekerja</h2>
            <p class="text-slate-600">Proses sederhana dari konsultasi hingga pengiriman selesai.</p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Konsultasi', 'desc' => 'Tim kami menganalisis kebutuhan logistik bisnis Anda.'],
                    ['num' => '02', 'title' => 'Penawaran', 'desc' => 'Kami berikan proposal solusi dan pricing yang transparan.'],
                    ['num' => '03', 'title' => 'Eksekusi', 'desc' => 'Operasional berjalan dengan monitoring real-time.'],
                    ['num' => '04', 'title' => 'Evaluasi', 'desc' => 'Review berkala dan optimasi berkelanjutan.'],
                ];
            @endphp
            @foreach ($steps as $i => $step)
                <div class="relative">
                    <div class="text-5xl font-bold text-blue-100 mb-4">{{ $step['num'] }}</div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-slate-600 text-sm">{{ $step['desc'] }}</p>
                    @if ($i < 3)
                        <div class="hidden md:block absolute top-8 right-0 translate-x-1/2 w-8 h-px bg-slate-300"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Butuh solusi custom?</h2>
        <p class="text-slate-600 mb-8">Kami siap merancang layanan logistik yang sesuai dengan kebutuhan spesifik bisnis Anda.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-brand text-white rounded-lg font-semibold hover:bg-brand-dark transition-colors">
            Konsultasi Gratis
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>
@endsection
