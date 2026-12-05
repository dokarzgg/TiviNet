@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('subtitle', 'Unggah dan kelola dokumentasi foto instalasi, perangkat, dan jaringan.')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" action="{{ route('admin.galleries.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau kategori galeri"
               aria-label="Cari galeri" class="field w-full sm:w-64">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        @if ($search !== '')
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary shrink-0">
        <i class="bi bi-plus-lg"></i> Tambah Foto Galeri
    </a>
</div>

<div class="card-soft overflow-hidden">
    @if ($galleries->isEmpty())
        <div class="p-10 text-center">
            <i class="bi bi-images text-4xl text-slate-500"></i>
            <h2 class="mt-3 text-lg font-bold text-ink">Belum ada foto galeri</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan foto dokumentasi baru untuk ditampilkan di halaman Galeri publik.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wide text-ink">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Preview Gambar</th>
                        <th class="px-5 py-3.5">Judul & Keterangan</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($galleries as $index => $gallery)
                        <tr class="hover:bg-slate-50">
                            <td class="tabular px-5 py-3.5 font-medium text-slate-600">{{ $galleries->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5">
                                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="h-14 w-24 rounded-lg border border-slate-200 object-cover">
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-ink">{{ $gallery->title }}</p>
                                <p class="line-clamp-2 max-w-md text-xs text-slate-600">{{ $gallery->description ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($gallery->category)
                                    <span class="rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-ink">{{ $gallery->category }}</span>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                       class="inline-flex min-h-[36px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-ink hover:bg-slate-50">
                                        <i class="bi bi-pencil"></i> Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}"
                                          data-confirm-delete="Hapus item galeri '{{ $gallery->title }}' beserta file gambarnya?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-[36px] items-center gap-1 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if ($galleries->hasPages())
    <div class="mt-6">{{ $galleries->links() }}</div>
@endif
@endsection
