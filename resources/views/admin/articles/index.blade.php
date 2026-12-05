@extends('layouts.admin')

@section('title', 'Kelola Artikel / Berita')
@section('subtitle', 'Tambah, ubah, publikasikan, atau hapus artikel informasi untuk pengunjung.')

@section('content')
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi artikel"
               aria-label="Cari artikel" class="field w-full sm:w-64">
        <select name="status" aria-label="Filter status artikel" class="field w-full sm:w-40">
            <option value="">Semua Status</option>
            <option value="publish" @selected($status === 'publish')>Publish</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        @if ($search !== '' || $status)
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary shrink-0">
        <i class="bi bi-plus-lg"></i> Tambah Artikel
    </a>
</div>

<div class="card-soft overflow-hidden">
    @if ($articles->isEmpty())
        <div class="p-10 text-center">
            <i class="bi bi-newspaper text-4xl text-slate-500"></i>
            <h2 class="mt-3 text-lg font-bold text-ink">Belum ada artikel ditemukan</h2>
            <p class="mt-1 text-sm text-slate-600">Silakan tambahkan artikel baru atau ubah kata kunci pencarian Anda.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wide text-ink">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Gambar</th>
                        <th class="px-5 py-3.5">Judul & Slug</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal Publish</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($articles as $index => $article)
                        <tr class="hover:bg-slate-50">
                            <td class="tabular px-5 py-3.5 font-medium text-slate-600">{{ $articles->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5">
                                @if ($article->image_url)
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-12 w-20 rounded-lg border border-slate-200 object-cover">
                                @else
                                    <span class="inline-flex h-12 w-20 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-600">
                                        <i class="bi bi-image"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-ink">{{ $article->title }}</p>
                                <p class="text-xs text-slate-600">/artikel/{{ $article->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block rounded-md px-2.5 py-1 text-xs font-semibold {{ $article->status === 'publish' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-900' }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </td>
                            <td class="tabular px-5 py-3.5 text-slate-600">
                                {{ $article->published_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="inline-flex min-h-[36px] items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-ink hover:bg-slate-50">
                                        <i class="bi bi-pencil"></i> Ubah
                                    </a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                          data-confirm-delete="Hapus artikel '{{ $article->title }}' beserta gambarnya?">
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

@if ($articles->hasPages())
    <div class="mt-6">{{ $articles->links() }}</div>
@endif
@endsection
