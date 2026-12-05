@extends('layouts.public')

@section('title', 'Artikel & Berita')
@section('description', 'Artikel, tips jaringan WiFi, dan kabar terbaru dari ' . $company->name)

@section('content')
<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Artikel</span>
        </nav>
        <h1 class="mb-2 text-3xl font-bold text-ink sm:text-4xl">Artikel & Berita</h1>
        <p class="max-w-2xl text-sm text-slate-600 sm:text-base">Tips optimasi WiFi, panduan memilih paket internet, dan informasi layanan dari {{ $company->name }}.</p>
    </div>
</header>

<section class="section">
    <div class="container-x">
        <form method="GET" action="{{ route('articles.index') }}" class="mb-8 flex flex-wrap items-center gap-2.5">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari artikel atau tips WiFi"
                   aria-label="Cari artikel" class="field w-full sm:max-w-sm">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari Artikel
            </button>
            @if ($search !== '')
                <a href="{{ route('articles.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>

        @if ($articles->isEmpty())
            <div class="card-soft p-10 text-center">
                <i class="bi bi-newspaper text-4xl text-slate-500"></i>
                <h2 class="mt-3 text-lg font-bold text-ink">Artikel belum tersedia</h2>
                <p class="muted mt-1 text-sm">Belum ada artikel yang cocok dengan pencarian Anda atau belum ada artikel yang diterbitkan.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="card-soft card-hover flex flex-col overflow-hidden">
                        @if ($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="aspect-video w-full border-b border-slate-200 object-cover">
                        @else
                            <div class="flex aspect-video items-center justify-center border-b border-slate-200 bg-slate-100 text-4xl text-slate-500">
                                <i class="bi bi-newspaper"></i>
                            </div>
                        @endif
                        <div class="flex flex-1 flex-col p-6">
                            <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-600">
                                <span><i class="bi bi-calendar3 mr-1"></i>{{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}</span>
                                @if ($article->author)
                                    <span>· {{ $article->author->name }}</span>
                                @endif
                            </div>
                            <h2 class="mb-2 text-lg font-bold text-ink">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-[#1d4ed8]">{{ $article->title }}</a>
                            </h2>
                            <p class="muted mb-5 grow text-sm leading-relaxed">{{ $article->summary }}</p>
                            <a href="{{ route('articles.show', $article->slug) }}" class="text-sm font-semibold text-[#1d4ed8] hover:underline">
                                Baca Artikel
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($articles->hasPages())
                <div class="mt-10">{{ $articles->links() }}</div>
            @endif
        @endif
    </div>
</section>
@endsection
