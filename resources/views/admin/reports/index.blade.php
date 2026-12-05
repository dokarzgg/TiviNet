@extends('layouts.admin')

@section('title', 'Laporan PDF Produk')
@section('subtitle', 'Pratinjau dan cetak laporan daftar paket layanan internet ke format PDF.')

@section('content')
<div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-2">
        <select name="category" aria-label="Filter kategori laporan" class="field w-full sm:w-48">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $key => $meta)
                <option value="{{ $key }}" @selected($category === $key)>{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <select name="status" aria-label="Filter status laporan" class="field w-full sm:w-40">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel"></i> Terapkan Filter
        </button>
        @if ($category || $status)
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <div class="flex shrink-0 flex-wrap gap-2">
        <a href="{{ route('admin.reports.products.pdf', array_filter(['category' => $category, 'status' => $status])) }}"
           target="_blank" rel="noopener" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak PDF
        </a>
        <a href="{{ route('admin.reports.products.pdf', array_filter(['category' => $category, 'status' => $status, 'download' => 1])) }}"
           class="btn btn-outline">
            <i class="bi bi-download"></i> Unduh PDF
        </a>
    </div>
</div>

<div class="card-soft overflow-hidden">
    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
        <h2 class="text-base font-bold text-ink">Pratinjau Data Laporan ({{ $products->count() }} Paket)</h2>
        <p class="text-xs text-slate-600">Perusahaan: {{ $company->name }} · Tanggal: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    </div>

    @if ($products->isEmpty())
        <div class="p-10 text-center text-sm text-slate-600">
            Tidak ada data produk yang cocok dengan filter saat ini.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wide text-ink">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Nama Paket</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Kecepatan</th>
                        <th class="px-5 py-3.5">Harga / Bulan</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($products as $index => $product)
                        <tr class="hover:bg-slate-50">
                            <td class="tabular px-5 py-3 font-medium text-slate-600">{{ $index + 1 }}</td>
                            <td class="px-5 py-3 font-bold text-ink">{{ $product->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $product->category_label }}</td>
                            <td class="tabular px-5 py-3 font-bold text-ink">{{ $product->speed_mbps }} Mbps</td>
                            <td class="tabular px-5 py-3 text-slate-700">{{ $product->price_rupiah }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-md px-2.5 py-0.5 text-xs font-semibold {{ $product->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
