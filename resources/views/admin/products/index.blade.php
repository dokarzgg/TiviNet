@extends('layouts.admin')

@section('title', 'Kelola Produk / Paket WiFi')
@section('subtitle', 'Atur paket layanan internet, harga, kecepatan, gambar, dan status tampil.')

@section('content')
<div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau ringkasan paket"
               aria-label="Cari produk" class="field w-full sm:w-56">
        <select name="category" aria-label="Filter kategori" class="field w-full sm:w-44">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $key => $meta)
                <option value="{{ $key }}" @selected($category === $key)>{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <select name="status" aria-label="Filter status" class="field w-full sm:w-36">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        @if ($search !== '' || $category || $status)
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <div class="flex shrink-0 flex-wrap items-center gap-2">
        <a href="{{ route('admin.reports.products.pdf') }}" class="btn btn-outline">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>
</div>

<div class="card-soft overflow-hidden">
    @if ($products->isEmpty())
        <div class="p-10 text-center">
            <i class="bi bi-router text-4xl text-slate-500"></i>
            <h2 class="mt-3 text-lg font-bold text-ink">Belum ada produk ditemukan</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan paket WiFi baru atau ubah filter pencarian Anda.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wide text-ink">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Gambar</th>
                        <th class="px-5 py-3.5">Paket & Kategori</th>
                        <th class="px-5 py-3.5">Kecepatan</th>
                        <th class="px-5 py-3.5">Harga / Bulan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($products as $index => $product)
                        <tr class="hover:bg-slate-50">
                            <td class="tabular px-5 py-3.5 font-medium text-slate-600">{{ $products->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-16 rounded-lg border border-slate-200 object-cover">
                                @else
                                    <span class="inline-flex h-12 w-16 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-lg text-[#1d4ed8]">
                                        <i class="bi {{ $product->icon }}"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-bold text-ink">{{ $product->name }}</span>
                                    @if ($product->is_popular)
                                        <span class="rounded-md bg-[#1d4ed8] px-2 py-0.5 text-[11px] font-semibold text-white">Terlaris</span>
                                    @endif
                                    @if ($product->is_featured)
                                        <span class="rounded-md border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-ink">Beranda</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600">{{ $product->category_label }}</p>
                            </td>
                            <td class="tabular px-5 py-3.5 font-bold text-ink">{{ $product->speed_mbps }} Mbps</td>
                            <td class="tabular px-5 py-3.5 font-medium text-slate-700">{{ $product->price_rupiah }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block rounded-md px-2.5 py-1 text-xs font-semibold {{ $product->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="inline-flex min-h-[36px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-ink hover:bg-slate-50">
                                        <i class="bi bi-pencil"></i> Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          data-confirm-delete="Hapus paket '{{ $product->name }}' beserta gambarnya?">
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

@if ($products->hasPages())
    <div class="mt-6">{{ $products->links() }}</div>
@endif
@endsection
