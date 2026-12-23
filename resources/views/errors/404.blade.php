@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')
@section('meta_description', 'Halaman yang Anda cari tidak ditemukan.')

@section('content')
<section class="py-24 sm:py-32 bg-white">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-7xl sm:text-8xl font-bold tracking-tight text-brand mb-4">404</div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-3">Halaman tidak ditemukan</h1>
        <p class="text-slate-600 mb-8">
            Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan. Silakan kembali ke beranda atau lacak kiriman Anda.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="px-6 py-3 bg-brand text-white rounded-lg font-semibold hover:bg-brand-dark transition-colors">
                Kembali ke Beranda
            </a>
            <a href="{{ route('tracking') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-50 hover:border-slate-300 transition-colors">
                Cek Resi
            </a>
        </div>
    </div>
</section>
@endsection
