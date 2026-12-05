{{-- Navbar Nordic Signal: latar putih bersih, garis pemisah tipis, aksen cobalt selektif --}}
@php
    $link = fn ($active) => 'block rounded-lg px-3.5 py-2.5 text-sm transition ' . ($active
        ? 'bg-[#eff6ff] font-bold text-[#1d4ed8]'
        : 'font-medium text-slate-700 hover:bg-slate-100 hover:text-ink');
@endphp
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white">
    <div class="container-x relative">
        <div class="flex items-center justify-between gap-4 py-3.5">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-xl font-bold tracking-tight text-ink">
                @include('partials.logo', ['uid' => 'hdr', 'size' => 34])
                <span class="leading-none">{{ $company->short_name }}<span class="text-[#1d4ed8]">net</span></span>
            </a>

            <nav id="mainNav" aria-label="Navigasi utama"
                 class="absolute inset-x-0 top-full hidden border-b border-slate-200 bg-white px-4 pb-5 pt-2 shadow-lg lg:static lg:flex lg:flex-1 lg:items-center lg:justify-center lg:gap-1 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none">
                <a class="{{ $link(request()->routeIs('home')) }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ $link(request()->routeIs('about')) }}" href="{{ route('about') }}">Tentang Kami</a>
                <a class="{{ $link(request()->routeIs('products.*')) }}" href="{{ route('products.index') }}">Produk</a>
                <a class="{{ $link(request()->routeIs('articles.*')) }}" href="{{ route('articles.index') }}">Artikel</a>
                <a class="{{ $link(request()->routeIs('galleries.*')) }}" href="{{ route('galleries.index') }}">Galeri</a>
                <a class="{{ $link(request()->routeIs('contact')) }}" href="{{ route('contact') }}">Kontak</a>
                <button type="button" data-modal-open="installModal" class="btn btn-primary mt-3 w-full lg:hidden">
                    Pasang WiFi
                </button>
            </nav>

            <button type="button" data-modal-open="installModal" class="btn btn-primary hidden lg:inline-flex">
                Pasang WiFi
            </button>

            <button id="navToggle" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu"
                    class="inline-flex size-11 items-center justify-center rounded-lg border border-slate-200 text-2xl text-ink hover:bg-slate-100 lg:hidden">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
</header>
