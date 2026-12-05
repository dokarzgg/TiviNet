@extends('layouts.public')

@section('title', $article->title)
@section('description', $article->summary)

@section('content')
<header class="page-bg py-12">
    <div class="container-x">
        <nav aria-label="breadcrumb" class="mb-3 text-xs font-medium text-slate-600">
            <a href="{{ route('home') }}" class="text-[#1d4ed8] hover:underline">Beranda</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <a href="{{ route('articles.index') }}" class="text-[#1d4ed8] hover:underline">Artikel</a>
            <span class="mx-1.5 text-slate-500">/</span>
            <span>Detail</span>
        </nav>
        <h1 class="mb-3 max-w-4xl text-3xl font-bold text-ink sm:text-4xl">{{ $article->title }}</h1>
        <p class="text-sm text-slate-600">
            Diterbitkan {{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}
            @if ($article->author)
                · Oleh {{ $article->author->name }}
            @endif
        </p>
    </div>
</header>

<section class="section">
    <div class="container-x">
        <div class="grid gap-10 lg:grid-cols-12">
            <article class="card-soft overflow-hidden p-6 sm:p-9 lg:col-span-8">
                @if ($article->image_url)
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="mb-6 max-h-[380px] w-full rounded-lg border border-slate-200 object-cover">
                @endif

                <div class="space-y-4 text-base leading-relaxed text-slate-700">
                    @foreach (preg_split('/\r\n\r\n|\n\n/', (string) $article->content) as $paragraph)
                        <p class="whitespace-pre-line">{{ trim($paragraph) }}</p>
                    @endforeach
                </div>

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <a href="{{ route('articles.index') }}" class="btn btn-outline">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
                    </a>
                </div>
            </article>

            <aside class="space-y-6 lg:col-span-4">
                <div class="card-soft p-6">
                    <h2 class="mb-4 text-base font-bold text-ink">Artikel Lainnya</h2>
                    @if ($relatedArticles->isEmpty())
                        <p class="muted text-sm">Belum ada artikel lainnya.</p>
                    @else
                        <div class="divide-y divide-slate-200">
                            @foreach ($relatedArticles as $item)
                                <a href="{{ route('articles.show', $item->slug) }}" class="block py-3 first:pt-0 last:pb-0 transition hover:text-[#1d4ed8]">
                                    <p class="text-xs font-medium text-slate-600">{{ $item->published_at?->format('d M Y') ?? $item->created_at->format('d M Y') }}</p>
                                    <h3 class="mt-1 text-sm font-bold text-ink">{{ $item->title }}</h3>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="hero-bg rounded-xl p-6 text-white">
                    <h2 class="mb-2 text-lg font-bold !text-white">Butuh WiFi cepat di rumah?</h2>
                    <p class="mb-5 text-sm text-slate-200">Pilih paket dari 10 hingga 500 Mbps dan jadwalkan pemasangan langsung dari website.</p>
                    <button type="button" data-modal-open="installModal" class="btn btn-sky w-full">
                        Pasang WiFi Sekarang
                    </button>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
