@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Hero -->
<section class="relative bg-gradient-to-b from-slate-50 to-white pt-32 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-medium mb-6">
                Tentang LogiTrans
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6">
                Mitra logistik terpercaya untuk bisnis Anda
            </h1>
            <p class="text-lg text-slate-600 leading-relaxed">
                Sejak 2010, LogiTrans telah membantu ribuan bisnis di Indonesia mengelola rantai pasok mereka dengan solusi logistik yang efisien, transparan, dan teknologi-driven.
            </p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-16 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="text-4xl font-bold text-slate-900">16+</div>
                <div class="mt-2 text-sm text-slate-600">Tahun Pengalaman</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-slate-900">2,500+</div>
                <div class="mt-2 text-sm text-slate-600">Klien Aktif</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-slate-900">34</div>
                <div class="mt-2 text-sm text-slate-600">Provinsi Terjangkau</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-slate-900">99.2%</div>
                <div class="mt-2 text-sm text-slate-600">Tingkat Ketepatan Waktu</div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div class="bg-white rounded-2xl p-8 border border-slate-200">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Visi</h2>
                <p class="text-slate-600 leading-relaxed">
                    Menjadi perusahaan logistik terdepan di Asia Tenggara yang mengintegrasikan teknologi modern dengan layanan berkualitas tinggi untuk menciptakan rantai pasok yang efisien dan berkelanjutan.
                </p>
            </div>
            <div class="bg-white rounded-2xl p-8 border border-slate-200">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Misi</h2>
                <ul class="space-y-3 text-slate-600">
                    <li class="flex gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                        Menyediakan layanan pengiriman yang cepat, aman, dan terjangkau
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                        Mengembangkan teknologi tracking real-time untuk transparansi penuh
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                        Membangun kemitraan jangka panjang dengan setiap klien
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                        Berkontribusi pada pengurangan jejak karbon melalui optimasi rute
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Nilai yang Kami Pegang</h2>
            <p class="text-slate-600">Prinsip-prinsip yang menjadi fondasi setiap layanan kami.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @php
                $values = [
                    ['title' => 'Integritas', 'desc' => 'Transparan dalam setiap komunikasi dan pricing. Tidak ada biaya tersembunyi.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['title' => 'Inovasi', 'desc' => 'Terus berinvestasi dalam teknologi untuk memberikan solusi logistik yang lebih cerdas.', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                    ['title' => 'Keandalan', 'desc' => 'Komitmen pada ketepatan waktu dan keamanan setiap pengiriman yang kami tangani.', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                ];
            @endphp
            @foreach ($values as $v)
                <div class="p-8 rounded-2xl border border-slate-200 hover:border-slate-300 hover:shadow-sm transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $v['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-3">{{ $v['title'] }}</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $v['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-slate-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Siap bermitra dengan kami?</h2>
        <p class="text-slate-300 mb-8">Diskusikan kebutuhan logistik bisnis Anda dengan tim kami.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-brand text-white rounded-lg font-semibold hover:bg-brand-dark transition-colors">
            Hubungi Kami
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>
@endsection
