@extends('layouts.app')

@section('title', 'Cek Resi')
@section('meta_description', 'Lacak status kiriman LogiTrans secara real-time dengan nomor resi Anda.')

@section('content')
<!-- Hero -->
<section class="relative bg-gradient-to-b from-slate-50 to-white pt-24 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-medium mb-6">
                Lacak Kiriman
            </div>
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-slate-900 mb-4">
                Lacak paket Anda secara real-time
            </h1>
            <p class="text-lg text-slate-600 leading-relaxed">
                Masukkan nomor resi untuk melihat posisi dan riwayat perjalanan kiriman Anda.
            </p>
        </div>
    </div>
</section>

<!-- Search Form -->
<section class="pb-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('tracking') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label for="resi" class="sr-only">Nomor Resi</label>
                <input type="text" id="resi" name="resi" value="{{ $resi }}" maxlength="50"
                    placeholder="Masukkan nomor resi, contoh: LT-2026-0001"
                    class="w-full px-4 py-3.5 rounded-lg border border-slate-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-all text-base">
            </div>
            <button type="submit"
                class="px-8 py-3.5 bg-brand text-white rounded-lg font-semibold hover:bg-brand-dark transition-colors whitespace-nowrap">
                Lacak Kiriman
            </button>
        </form>
        <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            <span>Coba nomor demo:</span>
            @foreach ([
                ['resi' => 'LT-2026-0001', 'label' => 'Dalam Perjalanan'],
                ['resi' => 'LT-2026-0002', 'label' => 'Terkirim'],
                ['resi' => 'LT-2026-0003', 'label' => 'Menunggu Penjemputan'],
            ] as $demo)
                <a href="{{ route('tracking', ['resi' => $demo['resi']]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-200 bg-slate-50 hover:border-brand hover:text-brand transition-colors font-medium text-slate-600">
                    {{ $demo['resi'] }} · {{ $demo['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($searched)
    <section class="py-10 bg-slate-50 border-y border-slate-100 flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($shipment)
                @php
                    $statusClasses = match ($shipment->status) {
                        'delivered' => 'bg-green-50 text-green-700 border-green-200',
                        'in_transit' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'out_for_delivery' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'picked_up' => 'bg-sky-50 text-sky-700 border-sky-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    $statusLabels = \App\Models\Shipment::STATUS_LABELS;
                @endphp

                <!-- Shipment Summary -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden mb-8">
                    <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="text-sm text-slate-500 mb-1">Nomor Resi</div>
                            <div class="text-2xl font-bold text-slate-900 tracking-tight">{{ $shipment->tracking_number }}</div>
                        </div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-sm font-semibold {{ $statusClasses }} self-start sm:self-auto">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            {{ $shipment->statusLabel() }}
                        </span>
                    </div>
                    <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">Layanan</div>
                            <div class="text-sm font-semibold text-slate-900">{{ $shipment->service_type }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">Rute</div>
                            <div class="text-sm font-semibold text-slate-900 flex items-center gap-1.5 flex-wrap">
                                <span>{{ $shipment->origin }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                                <span>{{ $shipment->destination }}</span>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">Penerima</div>
                            <div class="text-sm font-semibold text-slate-900">{{ $shipment->receiver_name }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">Berat</div>
                            <div class="text-sm font-semibold text-slate-900">{{ $shipment->weight ? number_format((float) $shipment->weight, 2, ',', '.') . ' kg' : '-' }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">Tanggal Kirim</div>
                            <div class="text-sm font-semibold text-slate-900">
                                {{ $shipment->shipped_at ? $shipment->shipped_at->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                                {{ $shipment->status === 'delivered' ? 'Terkirim Pada' : 'Estimasi Tiba' }}
                            </div>
                            <div class="text-sm font-semibold text-slate-900">
                                @if ($shipment->status === 'delivered' && $shipment->delivered_at)
                                    {{ $shipment->delivered_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                @elseif ($shipment->estimated_delivery)
                                    {{ $shipment->estimated_delivery->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-lg font-semibold text-slate-900 mb-6">Riwayat Perjalanan</h2>
                    <div class="relative">
                        <div class="absolute left-[7px] top-2 bottom-2 w-px bg-slate-200"></div>
                        <ul class="space-y-6">
                            @foreach ($shipment->events as $event)
                                <li class="relative pl-8">
                                    @if ($loop->first)
                                        <span class="absolute left-0 top-1 w-4 h-4 rounded-full bg-brand ring-4 ring-brand/15"></span>
                                    @else
                                        <span class="absolute left-0 top-1 w-4 h-4 rounded-full bg-slate-300 ring-4 ring-slate-100"></span>
                                    @endif
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <span class="text-sm font-semibold text-slate-900">{{ $statusLabels[$event->status] ?? ucfirst($event->status) }}</span>
                                        <span class="text-xs text-slate-500">{{ $event->occurred_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                    @if ($event->location)
                                        <div class="text-sm text-slate-600 mt-0.5">{{ $event->location }}</div>
                                    @endif
                                    <p class="text-sm text-slate-500 mt-0.5">{{ $event->description }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                <!-- Not Found -->
                <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center max-w-2xl mx-auto">
                    <div class="w-14 h-14 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-slate-900 mb-2">Nomor resi tidak ditemukan</h2>
                    <p class="text-slate-600 mb-6">
                        Resi <span class="font-semibold text-slate-900">{{ $resi }}</span> tidak terdaftar. Periksa kembali penulisan nomor resi atau coba salah satu nomor demo di atas.
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-brand text-white rounded-lg text-sm font-semibold hover:bg-brand-dark transition-colors">
                        Hubungi Customer Service
                    </a>
                </div>
            @endif
        </div>
    </section>
@endif

<!-- Help -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-xl font-semibold text-slate-900 mb-2">Kendala dengan kiriman Anda?</h2>
            <p class="text-slate-600 mb-4">Tim customer service kami siap membantu 24/7 untuk pertanyaan seputar pengiriman.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-brand font-semibold hover:text-brand-dark transition-colors">
                Hubungi Kami
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection
