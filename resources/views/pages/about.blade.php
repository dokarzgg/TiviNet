@extends('layouts.public')

@section('title', 'Tentang Kami')
@section('description', 'Profil, visi, misi, nilai, dan lokasi ' . $company->name . ' - penyedia layanan internet WiFi.')

@section('content')

<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Tentang Kami</span>
        </nav>
        <h1 class="mb-2 text-3xl font-bold text-ink sm:text-4xl">Tentang Kami</h1>
        <p class="max-w-2xl text-sm text-slate-600 sm:text-base">Mengenal {{ $company->name }} dan komitmen kami menghadirkan layanan internet yang cepat dan stabil.</p>
    </div>
</header>

{{-- Profil --}}
<section class="section">
    <div class="container-x">
        <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-6">
                <span class="eyebrow">Profil Perusahaan</span>
                <h2 class="section-title mb-4">{{ $company->name }}</h2>
                <p class="muted mb-4 whitespace-pre-line text-base leading-relaxed">{{ $company->description }}</p>
                <p class="text-sm font-medium text-slate-700">{{ $company->tagline }}.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-6">
                @foreach ([
                    ['bi-speedometer2', 'Cepat dan stabil', 'Koneksi yang nyaman untuk bekerja, belajar, dan hiburan keluarga.'],
                    ['bi-tools', 'Pemasangan rapi', 'Teknisi kami memasang perangkat dan memastikan WiFi siap dipakai.'],
                    ['bi-cash-coin', 'Harga transparan', 'Biaya bulanan jelas sesuai paket tanpa biaya tersembunyi.'],
                    ['bi-headset', 'Bantuan cepat', 'Hubungi kami lewat WhatsApp kapan pun membutuhkan dukungan.'],
                ] as [$icon, $title, $text])
                    <div class="card-soft p-5">
                        <span class="icon-tile mb-3"><i class="bi {{ $icon }}"></i></span>
                        <h3 class="mb-1 text-base font-bold text-ink">{{ $title }}</h3>
                        <p class="text-sm text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="section section-tint">
    <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="card-soft p-7 lg:col-span-5">
                <span class="icon-tile mb-4"><i class="bi bi-eye"></i></span>
                <h2 class="mb-2 text-xl font-bold text-ink">Visi</h2>
                <p class="text-sm leading-relaxed text-slate-600">{{ $company->vision }}</p>
            </div>
            <div class="card-soft p-7 lg:col-span-7">
                <span class="icon-tile mb-4"><i class="bi bi-flag"></i></span>
                <h2 class="mb-3 text-xl font-bold text-ink">Misi</h2>
                <ul class="grid list-disc gap-2 pl-5 text-sm text-slate-600">
                    @foreach ($company->mission_items as $misi)
                        <li>{{ $misi }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Nilai --}}
<section class="section">
    <div class="container-x">
        <div class="mb-10 max-w-xl">
            <span class="eyebrow">Nilai Kami</span>
            <h2 class="section-title">Prinsip kerja yang kami pegang</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Kepercayaan', 'Bekerja jujur dan terbuka kepada setiap pelanggan.'],
                ['Kecepatan', 'Respons pertanyaan dan pemasangan yang sigap.'],
                ['Kualitas', 'Menjaga kestabilan jaringan sebagai prioritas utama.'],
                ['Kepedulian', 'Mendengar dan membantu menyelesaikan kendala pelanggan.'],
            ] as $i => [$title, $text])
                <div class="card-soft p-6">
                    <span class="step-num mb-3">0{{ $i + 1 }}</span>
                    <h3 class="mb-1 text-base font-bold text-ink">{{ $title }}</h3>
                    <p class="text-sm text-slate-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lokasi --}}
<section class="section section-tint">
    <div class="container-x">
        <div class="card-soft grid items-center gap-8 p-7 lg:grid-cols-12 lg:p-10">
            <div class="lg:col-span-8">
                <span class="eyebrow">Lokasi & Layanan</span>
                <h2 class="section-title mb-6">Kunjungi atau hubungi kami</h2>
                <ul class="grid gap-4 text-sm">
                    <li class="flex gap-3.5">
                        <span class="icon-tile icon-tile-soft"><i class="bi bi-geo-alt"></i></span>
                        <div><strong class="block text-ink">Alamat</strong><span class="text-slate-600">{{ $company->address }}</span></div>
                    </li>
                    <li class="flex gap-3.5">
                        <span class="icon-tile icon-tile-soft"><i class="bi bi-whatsapp"></i></span>
                        <div><strong class="block text-ink">WhatsApp</strong><span class="text-slate-600">{{ $company->whatsapp_display }}</span></div>
                    </li>
                    @if ($company->hours)
                        <li class="flex gap-3.5">
                            <span class="icon-tile icon-tile-soft"><i class="bi bi-clock"></i></span>
                            <div><strong class="block text-ink">Jam layanan</strong><span class="text-slate-600">{{ $company->hours }}</span></div>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="lg:col-span-4 lg:text-right">
                @if ($company->maps_url)
                    <a href="{{ $company->maps_url }}" target="_blank" rel="noopener" class="btn btn-primary btn-lg">
                        <i class="bi bi-map"></i> Buka di Google Maps
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="container-x">
        <div class="hero-bg rounded-xl px-8 py-10 text-white lg:flex lg:items-center lg:justify-between">
            <div class="mb-6 lg:mb-0">
                <h2 class="mb-1.5 text-2xl font-bold !text-white">Siap memasang WiFi di tempat Anda?</h2>
                <p class="text-sm text-slate-200">Pilih paket dan kirim pendaftaran online, tim kami siap melayani.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-sky btn-lg shrink-0">Lihat Produk</a>
        </div>
    </div>
</section>

@endsection
