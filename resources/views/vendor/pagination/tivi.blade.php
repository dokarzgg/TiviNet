@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-2 text-sm font-semibold">
        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex min-h-[40px] items-center rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-slate-500">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-[40px] items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-ink transition hover:bg-slate-100">Sebelumnya</a>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-slate-500">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="tabular inline-flex min-h-[40px] items-center rounded-lg bg-[#1d4ed8] px-3.5 py-2 text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="tabular inline-flex min-h-[40px] items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-ink transition hover:bg-slate-100">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-[40px] items-center rounded-lg border border-[#1d4ed8] bg-[#1d4ed8] px-3.5 py-2 text-white transition hover:bg-[#1e40af]">Berikutnya</a>
        @else
            <span class="inline-flex min-h-[40px] items-center rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-slate-500">Berikutnya</span>
        @endif
    </nav>
@endif
