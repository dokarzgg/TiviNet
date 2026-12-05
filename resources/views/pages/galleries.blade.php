@extends('layouts.public')

@section('title', 'Galeri')
@section('description', 'Dokumentasi pemasangan WiFi, perangkat, dan infrastruktur jaringan ' . $company->name)

@section('content')
<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Galeri</span>
        </nav>
        <h1 class="mb-2 text-3xl font-bold text-ink sm:text-4xl">Galeri Kegiatan & Infrastruktur</h1>
        <p class="max-w-2xl text-sm text-slate-600 sm:text-base">Dokumentasi perangkat jaringan, proses instalasi, dan layanan {{ $company->name }}.</p>
    </div>
</header>

<section class="section">
    <div class="container-x">
        @if ($categories->isNotEmpty())
            <div class="mb-8 flex flex-wrap items-center gap-2">
                <a href="{{ route('galleries.index') }}"
                   class="inline-flex min-h-[38px] items-center rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $category === '' ? 'bg-[#1d4ed8] text-white' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('galleries.index', ['kategori' => $cat]) }}"
                       class="inline-flex min-h-[38px] items-center rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $category === $cat ? 'bg-[#1d4ed8] text-white' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif

        @if ($galleries->isEmpty())
            <div class="card-soft p-10 text-center">
                <i class="bi bi-images text-4xl text-slate-500"></i>
                <h2 class="mt-3 text-lg font-bold text-ink">Belum ada foto galeri</h2>
                <p class="muted mt-1 text-sm">Foto dokumentasi layanan belum ditambahkan oleh administrator.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $item)
                    <figure class="card-soft card-hover overflow-hidden">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-video w-full border-b border-slate-200 object-cover">
                        <figcaption class="p-5">
                            @if ($item->category)
                                <span class="mb-2 inline-block rounded-md border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-xs font-semibold text-slate-700">{{ $item->category }}</span>
                            @endif
                            <h2 class="text-base font-bold text-ink">{{ $item->title }}</h2>
                            @if ($item->description)
                                <p class="muted mt-1.5 text-sm leading-relaxed">{{ $item->description }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            @if ($galleries->hasPages())
                <div class="mt-10">{{ $galleries->links() }}</div>
            @endif
        @endif
    </div>
</section>
@endsection
