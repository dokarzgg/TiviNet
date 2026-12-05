@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('subtitle', 'Informasi perusahaan yang ditampilkan pada seluruh halaman publik website.')

@section('content')
@if (! $profile)
    <div class="card-soft p-8 text-center">
        <span class="icon-tile mx-auto mb-4"><i class="bi bi-building"></i></span>
        <h2 class="text-xl font-bold text-ink">Profil Perusahaan Belum Diisi</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
            Saat ini website memakai data cadangan dari konfigurasi. Buat data profil perusahaan di database agar bisa dikelola dari panel admin.
        </p>
        <div class="mt-6">
            <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Buat Profil Perusahaan
            </a>
        </div>
    </div>
@else
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-ink">{{ $profile->name }}</h2>
            <p class="text-sm text-slate-600">{{ $profile->tagline }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.company-profile.edit', $profile) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Ubah Profil
            </a>
            <form method="POST" action="{{ route('admin.company-profile.destroy', $profile) }}"
                  data-confirm-delete="Hapus data profil perusahaan ini? Website akan kembali memakai data default sampai Anda membuatnya lagi.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn border border-red-200 bg-white text-red-700 hover:bg-red-50">
                    <i class="bi bi-trash3"></i> Hapus Data
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="card-soft space-y-5 p-6 lg:col-span-4">
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Logo Perusahaan</p>
                <div class="flex items-center gap-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                    @if ($profile->logo_url)
                        <img src="{{ $profile->logo_url }}" alt="Logo {{ $profile->name }}" class="h-14 w-auto rounded-lg object-contain">
                    @else
                        @include('partials.logo', ['uid' => 'adm-cp', 'size' => 44])
                        <span class="text-xs text-slate-600">Menggunakan logo vektor bawaan</span>
                    @endif
                </div>
            </div>

            <div class="space-y-3.5 text-sm">
                <div>
                    <p class="text-xs font-semibold text-slate-600">Nama Singkat</p>
                    <p class="font-semibold text-ink">{{ $profile->short_name }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-600">Email</p>
                    <p class="font-semibold text-ink">{{ $profile->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-600">WhatsApp / Telepon</p>
                    <p class="tabular font-semibold text-ink">{{ $profile->whatsapp_display }} ({{ $profile->whatsapp }})</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-600">Jam Layanan</p>
                    <p class="font-semibold text-ink">{{ $profile->hours ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-600">Alamat</p>
                    <p class="text-slate-700">{{ $profile->address }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-600">Sosial Media</p>
                    @if (count($profile->social_links))
                        <ul class="mt-1 space-y-1">
                            @foreach ($profile->social_links as $label => $url)
                                <li>
                                    <a href="{{ $url }}" target="_blank" rel="noopener" class="font-semibold text-[#1d4ed8] hover:underline">
                                        {{ $label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-slate-600">Belum ada tautan sosial media</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-soft space-y-6 p-6 lg:col-span-8">
            <div>
                <h3 class="mb-2 text-base font-bold text-ink">Deskripsi Perusahaan</h3>
                <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $profile->description }}</p>
            </div>
            <div class="border-t border-slate-200 pt-5">
                <h3 class="mb-2 text-base font-bold text-ink">Visi</h3>
                <p class="text-sm leading-relaxed text-slate-700">{{ $profile->vision }}</p>
            </div>
            <div class="border-t border-slate-200 pt-5">
                <h3 class="mb-2 text-base font-bold text-ink">Misi</h3>
                <ul class="list-disc space-y-1.5 pl-5 text-sm text-slate-700">
                    @foreach ($profile->mission_items as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
@endsection
