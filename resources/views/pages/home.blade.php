@extends('layouts.public')

@section('description', $company->name . ' - ' . $company->tagline . '. Pilih paket 10 hingga 500 Mbps, daftar online, teknisi kami yang memasang.')

@section('content')

{{-- ============ HERO: Split Asimetris Bersih + Ringkasan Paket Langsung dari DB ============ --}}
<section class="border-b border-slate-200 bg-cloud py-14 lg:py-20">
    <div class="container-x">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.08em] text-[#1d4ed8]">
                    {{ $company->name }}
                </p>
                <h1 class="mb-4 text-3xl font-bold leading-tight tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Koneksi WiFi stabil untuk rumah dan tempat usaha Anda.
                </h1>
                <p class="mb-8 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ $company->tagline }}. Pilih paket dari 10 hingga 500 Mbps, ajukan pemasangan secara daring, dan tim teknisi kami menangani instalasi hingga aktif.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" class="btn btn-primary btn-lg" data-modal-open="installModal">
                        Pasang WiFi Baru
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline btn-lg">
                        Lihat Produk
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3.5">
                        <h2 class="text-sm font-bold text-ink">Daftar Kecepatan Tersedia</h2>
                        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#1d4ed8] hover:underline">
                            Semua paket
                        </a>
                    </div>

                    @if ($featured->isEmpty())
                        <div class="p-6 text-center text-sm text-slate-600">
                            Belum ada paket unggulan yang aktif.
                        </div>
                    @else
                        <div class="divide-y divide-slate-200">
                            @foreach ($featured as $item)
                                <button type="button"
                                        data-modal-open="detail-{{ $item->id }}"
                                        class="flex w-full items-center justify-between gap-4 px-5 py-3.5 text-left transition hover:bg-slate-50">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-ink">{{ $item->name }}</p>
                                        <p class="truncate text-xs text-slate-600">{{ $item->category_label }}</p>
                                    </div>
                                    <div class="shrink-0 text-right tabular">
                                        <p class="text-sm font-bold text-[#1d4ed8]">{{ $item->speed_mbps }} Mbps</p>
                                        <p class="text-xs font-medium text-slate-600">{{ $item->price_rupiah }}/bln</p>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ PAKET WIFI UNGGULAN ============ --}}
<section class="section section-tint">
    <div class="container-x">
        <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <span class="eyebrow">Paket WiFi</span>
                <h2 class="section-title mb-2">Pilih kecepatan yang sesuai kebutuhan</h2>
                <p class="muted text-sm sm:text-base">
                    Lima pilihan paket paling banyak dipakai. Klik Lihat Detail untuk melihat cakupan perangkat dan langsung mendaftar.
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline shrink-0">
                Lihat Produk
            </a>
        </div>

        <div class="pkg-grid">
            @forelse ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="card-soft col-span-full p-8 text-center text-sm text-slate-600">
                    Belum ada paket. Jalankan <code>php artisan db:seed</code> untuk mengisi data awal.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ KEUNGGULAN & ALUR PEMASANGAN (Tata Letak Berbeda / Ritme Asimetris) ============ --}}
<section class="section bg-cloud">
    <div class="container-x">
        <div class="grid gap-12 lg:grid-cols-12">
            {{-- Kiri: Keunggulan dalam daftar garis bersih --}}
            <div class="lg:col-span-5">
                <span class="eyebrow">Keunggulan Layanan</span>
                <h2 class="section-title mb-6">Dirancang untuk pemakaian harian yang nyaman</h2>
                <div class="divide-y divide-slate-200 border-y border-slate-200 bg-white px-5 rounded-xl border">
                    @foreach ([
                        ['bi-speedometer2', 'Kecepatan Terukur', 'Pilihan 10 sampai 500 Mbps sesuai jumlah pengguna di rumah atau kantor Anda.'],
                        ['bi-infinity', 'Tanpa Batas Kuota', 'Akses internet sepuasnya tanpa batasan pemakaian kuota bulanan.'],
                        ['bi-tools', 'Instalasi oleh Teknisi', 'Tim kami memasang kabel, router, dan memastikan sinyal bekerja normal.'],
                        ['bi-headset', 'Dukungan Langsung', 'Kendala teknis dapat dikonsultasikan langsung lewat WhatsApp layanan.'],
                    ] as [$icon, $title, $text])
                        <div class="flex gap-4 py-4">
                            <span class="icon-tile"><i class="bi {{ $icon }}"></i></span>
                            <div>
                                <h3 class="text-sm font-bold text-ink">{{ $title }}</h3>
                                <p class="mt-0.5 text-sm text-slate-600">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kanan: Cara pasang 4 langkah --}}
            <div class="lg:col-span-7">
                <span class="eyebrow">Cara Pasang</span>
                <h2 class="section-title mb-6">Empat langkah menuju WiFi aktif</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        ['Pilih paket', 'Buka daftar produk dan tentukan paket Mbps yang paling pas.'],
                        ['Isi formulir', 'Klik Pasang WiFi Baru lalu lengkapi nama, WhatsApp, dan alamat lokasi.'],
                        ['Survei dan jadwal', 'Tim kami menghubungi Anda untuk konfirmasi jangkauan dan waktu pasang.'],
                        ['WiFi siap dipakai', 'Teknisi menyelesaikan pemasangan perangkat dan menguji koneksi di tempat.'],
                    ] as $i => [$title, $text])
                        <div class="card-soft p-5">
                            <div class="mb-3 flex items-center gap-3">
                                <span class="step-num">0{{ $i + 1 }}</span>
                                <h3 class="text-base font-bold text-ink">{{ $title }}</h3>
                            </div>
                            <p class="text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ ARTIKEL TERBARU ============ --}}
@if ($latestArticles->isNotEmpty())
<section class="section section-tint">
    <div class="container-x">
        <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="eyebrow">Artikel & Panduan</span>
                <h2 class="section-title">Kabar dan tips jaringan terbaru</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-outline shrink-0">Semua Artikel</a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($latestArticles as $article)
                <article class="card-soft card-hover flex flex-col overflow-hidden">
                    @if ($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="aspect-video w-full border-b border-slate-200 object-cover">
                    @else
                        <div class="flex aspect-video items-center justify-center border-b border-slate-200 bg-slate-100 text-3xl text-slate-500">
                            <i class="bi bi-newspaper"></i>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        <p class="mb-2 text-xs font-medium text-slate-600">
                            {{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}
                        </p>
                        <h3 class="mb-2 text-base font-bold text-ink">
                            <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-[#1d4ed8]">{{ $article->title }}</a>
                        </h3>
                        <p class="muted mb-4 grow text-sm leading-relaxed">{{ $article->summary }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="text-sm font-semibold text-[#1d4ed8] hover:underline">
                            Baca Artikel
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ CTA ============ --}}
<section class="py-14">
    <div class="container-x">
        <div class="hero-bg rounded-xl px-7 py-10 text-white sm:px-10 lg:flex lg:items-center lg:justify-between">
            <div class="mb-6 lg:mb-0">
                <h2 class="mb-1.5 text-2xl font-bold !text-white">Siap berlangganan internet stabil?</h2>
                <p class="text-sm text-slate-200 sm:text-base">Daftar online sekarang dan tim kami akan menjadwalkan pemasangan di lokasi Anda.</p>
            </div>
            <button type="button" class="btn btn-sky btn-lg shrink-0" data-modal-open="installModal">
                Pasang WiFi Baru
            </button>
        </div>
    </div>
</section>

{{-- Popup detail untuk paket di beranda --}}
@foreach ($featured as $product)
    @include('partials.product-modal', ['product' => $product])
@endforeach

@endsection
