@extends('layouts.public')

@section('title', 'Produk')
@section('description', 'Daftar paket WiFi ' . $company->name . ' dari 10 hingga 500 Mbps untuk rumahan, streaming & gaming, serta bisnis.')

@section('content')

<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Produk</span>
        </nav>
        <h1 class="mb-2 text-3xl font-bold text-ink sm:text-4xl">Produk Paket WiFi</h1>
        <p class="max-w-2xl text-sm text-slate-600 sm:text-base">Pilih paket sesuai kebutuhan Anda. Klik Lihat Detail, lalu Pasang Sekarang untuk mendaftar.</p>
    </div>
</header>

<section class="section">
    <div class="container-x">

        <div class="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-slate-600 tabular">
                Halaman <strong class="text-ink">{{ $products->currentPage() }}</strong> dari {{ $products->lastPage() }}
                · {{ $products->total() }} paket tersedia
            </div>

            {{-- Legenda spektrum kecepatan --}}
            <div class="flex items-center gap-3 text-xs font-semibold text-slate-600">
                <span>Lebih hemat</span>
                <span class="h-2.5 w-36 rounded-md border border-slate-200" style="background-image: linear-gradient(90deg, #8fd3f4, #0b5a94, #020f1f);"></span>
                <span>Lebih cepat</span>
            </div>
        </div>

        <div class="pkg-grid">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="card-soft col-span-full p-10 text-center">
                    <i class="bi bi-wifi-off text-4xl text-slate-500"></i>
                    <h2 class="mt-3 text-lg font-bold text-ink">Belum ada paket</h2>
                    <p class="muted text-sm">Jalankan <code>php artisan db:seed</code> untuk mengisi contoh data.</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="mt-10">{{ $products->links() }}</div>
        @endif
    </div>
</section>

@foreach ($products as $product)
    @include('partials.product-modal', ['product' => $product])
@endforeach

@endsection
