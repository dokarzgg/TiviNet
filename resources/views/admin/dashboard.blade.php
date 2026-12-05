@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan data konten dan layanan ' . $companyProfile->name)

@section('content')
<div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 sm:p-7">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#1d4ed8]">Panel Administrator</p>
            <h2 class="mt-1 text-xl font-bold text-ink sm:text-2xl">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-slate-600">
                Kelola profil perusahaan, paket produk WiFi, artikel berita, galeri kegiatan, dan laporan PDF dari satu tempat.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Artikel
            </a>
            <a href="{{ route('admin.reports.products.pdf') }}" class="btn btn-outline">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF Produk
            </a>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan Jumlah Data --}}
<div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <a href="{{ route('admin.articles.index') }}" class="card-soft card-hover flex items-center gap-4 p-5">
        <span class="icon-tile"><i class="bi bi-newspaper"></i></span>
        <div>
            <p class="text-xs font-semibold text-slate-600">Artikel / Berita</p>
            <p class="tabular text-2xl font-bold text-ink">{{ $stats['articles_total'] }}</p>
            <p class="text-xs text-slate-600">{{ $stats['articles_published'] }} terbit</p>
        </div>
    </a>

    <a href="{{ route('admin.products.index') }}" class="card-soft card-hover flex items-center gap-4 p-5">
        <span class="icon-tile"><i class="bi bi-router"></i></span>
        <div>
            <p class="text-xs font-semibold text-slate-600">Produk / Paket WiFi</p>
            <p class="tabular text-2xl font-bold text-ink">{{ $stats['products_total'] }}</p>
            <p class="text-xs text-slate-600">{{ $stats['products_active'] }} paket aktif</p>
        </div>
    </a>

    <a href="{{ route('admin.galleries.index') }}" class="card-soft card-hover flex items-center gap-4 p-5">
        <span class="icon-tile"><i class="bi bi-images"></i></span>
        <div>
            <p class="text-xs font-semibold text-slate-600">Galeri</p>
            <p class="tabular text-2xl font-bold text-ink">{{ $stats['galleries_total'] }}</p>
            <p class="text-xs text-slate-600">Dokumentasi foto</p>
        </div>
    </a>

    <a href="{{ route('admin.company-profile.index') }}" class="card-soft card-hover flex items-center gap-4 p-5">
        <span class="icon-tile"><i class="bi bi-building"></i></span>
        <div>
            <p class="text-xs font-semibold text-slate-600">Pendaftaran & Pesan</p>
            <p class="tabular text-2xl font-bold text-ink">{{ $stats['installations_total'] + $stats['messages_total'] }}</p>
            <p class="text-xs text-slate-600">{{ $stats['installations_total'] }} pasang, {{ $stats['messages_total'] }} pesan</p>
        </div>
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    {{-- Artikel Terbaru --}}
    <div class="card-soft overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-ink">Artikel Terbaru</h2>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-[#1d4ed8] hover:underline">Lihat semua</a>
        </div>
        @if ($recentArticles->isEmpty())
            <div class="p-6 text-center text-sm text-slate-600">
                Belum ada artikel. <a href="{{ route('admin.articles.create') }}" class="font-semibold text-[#1d4ed8] hover:underline">Buat artikel pertama</a>.
            </div>
        @else
            <div class="divide-y divide-slate-200">
                @foreach ($recentArticles as $article)
                    <div class="flex items-center justify-between gap-4 px-6 py-3.5">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ $article->title }}</p>
                            <p class="text-xs text-slate-600">{{ $article->published_at?->format('d M Y') ?? 'Belum dijadwalkan' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2.5 py-0.5 text-xs font-semibold {{ $article->status === 'publish' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-900' }}">
                            {{ ucfirst($article->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Produk Terbaru --}}
    <div class="card-soft overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-ink">Paket Layanan Terkini</h2>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#1d4ed8] hover:underline">Kelola produk</a>
        </div>
        @if ($recentProducts->isEmpty())
            <div class="p-6 text-center text-sm text-slate-600">
                Belum ada produk. <a href="{{ route('admin.products.create') }}" class="font-semibold text-[#1d4ed8] hover:underline">Tambah produk</a>.
            </div>
        @else
            <div class="divide-y divide-slate-200">
                @foreach ($recentProducts as $product)
                    <div class="flex items-center justify-between gap-4 px-6 py-3.5">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ $product->name }} ({{ $product->speed_mbps }} Mbps)</p>
                            <p class="tabular text-xs text-slate-600">{{ $product->category_label }} · {{ $product->price_rupiah }}/bulan</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2.5 py-0.5 text-xs font-semibold {{ $product->status === 'aktif' ? 'bg-[#eff6ff] text-[#1d4ed8]' : 'bg-slate-100 text-slate-700' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
