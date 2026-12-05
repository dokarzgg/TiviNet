@extends('layouts.public')

@section('title', 'Kontak')
@section('description', 'Hubungi ' . $company->name . ' untuk bertanya tentang paket WiFi dan pemasangan.')

@section('content')

<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Kontak</span>
        </nav>
        <h1 class="mb-2 text-3xl font-bold text-ink sm:text-4xl">Hubungi Kami</h1>
        <p class="max-w-2xl text-sm text-slate-600 sm:text-base">Punya pertanyaan seputar paket atau pemasangan? Kirim pesan atau hubungi WhatsApp kami.</p>
    </div>
</header>

<section class="section">
    <div class="container-x">
        <div class="grid gap-8 lg:grid-cols-12">

            {{-- Form --}}
            <div class="card-soft p-6 lg:col-span-7 lg:p-8">
                <h2 class="mb-6 text-xl font-bold text-ink">Kirim pesan</h2>

                @if (session('success'))
                    <div class="mb-5 flex gap-2.5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="alert">
                        <i class="bi bi-check-circle-fill mt-0.5"></i><div>{{ session('success') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">Mohon periksa kembali isian Anda.</div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" novalidate class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="name" class="label">Nama <span class="text-red-600">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="field {{ $errors->has('name') ? 'field-error' : '' }}">
                        @error('name') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email <span class="text-red-600">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="field {{ $errors->has('email') ? 'field-error' : '' }}">
                        @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label">Nomor telepon</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="field {{ $errors->has('phone') ? 'field-error' : '' }}">
                        @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="subject" class="label">Subjek <span class="text-red-600">*</span></label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required class="field {{ $errors->has('subject') ? 'field-error' : '' }}">
                        @error('subject') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="label">Pesan <span class="text-red-600">*</span></label>
                        <textarea id="message" name="message" rows="6" required placeholder="Tuliskan pertanyaan atau kebutuhan internet Anda" class="field {{ $errors->has('message') ? 'field-error' : '' }}">{{ old('message') }}</textarea>
                        @error('message') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan</button>
                    </div>
                </form>
            </div>

            {{-- Info --}}
            <div class="card-soft h-fit p-6 lg:col-span-5 lg:p-8">
                <h2 class="mb-6 text-xl font-bold text-ink">Informasi kontak</h2>
                <ul class="grid gap-5 text-sm">
                    <li class="flex gap-3.5">
                        <span class="icon-tile icon-tile-soft"><i class="bi bi-geo-alt"></i></span>
                        <div>
                            <strong class="block text-ink">Alamat</strong>
                            <span class="text-slate-600">{{ $company->address }}</span>
                            @if ($company->maps_url)
                                <a href="{{ $company->maps_url }}" target="_blank" rel="noopener" class="mt-0.5 block font-semibold text-[#1d4ed8] hover:underline">Buka di Google Maps</a>
                            @endif
                        </div>
                    </li>
                    <li class="flex gap-3.5">
                        <span class="icon-tile icon-tile-soft"><i class="bi bi-whatsapp"></i></span>
                        <div>
                            <strong class="block text-ink">WhatsApp</strong>
                            <a href="https://wa.me/{{ $company->whatsapp }}" target="_blank" rel="noopener" class="font-semibold text-[#1d4ed8] hover:underline">{{ $company->whatsapp_display }}</a>
                        </div>
                    </li>
                    <li class="flex gap-3.5">
                        <span class="icon-tile icon-tile-soft"><i class="bi bi-envelope"></i></span>
                        <div><strong class="block text-ink">Email</strong><span class="text-slate-600">{{ $company->email }}</span></div>
                    </li>
                    @if ($company->hours)
                        <li class="flex gap-3.5">
                            <span class="icon-tile icon-tile-soft"><i class="bi bi-clock"></i></span>
                            <div><strong class="block text-ink">Jam layanan</strong><span class="text-slate-600">{{ $company->hours }}</span></div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
