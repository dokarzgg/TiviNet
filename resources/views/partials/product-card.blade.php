{{-- Kartu paket WiFi Nordic Signal: permukaan putih datar ber-border tipis, strip gradasi biru di atas menandai tingkatan kecepatan Mbps. --}}
@php
    $g = $product->card_gradient;
@endphp
<article class="flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-150 hover:border-slate-300" data-speed="{{ $product->speed_mbps }}">
    {{-- Strip spektrum kecepatan: makin tinggi Mbps, makin gelap birunya --}}
    <div class="h-2 w-full" style="{{ $g['style'] }}" aria-hidden="true"></div>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-3 flex items-center justify-between gap-2">
            <span class="rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                {{ $product->category_label }}
            </span>
            @if ($product->is_popular)
                <span class="rounded-md bg-[#1d4ed8] px-2.5 py-1 text-xs font-semibold text-white">Terlaris</span>
            @endif
        </div>

        <div class="tabular mb-1 flex items-baseline gap-1.5">
            <span class="text-4xl font-bold tracking-tight text-ink">{{ $product->speed_mbps }}</span>
            <span class="text-sm font-semibold text-slate-600">Mbps</span>
        </div>

        <h3 class="text-base font-bold text-ink">{{ $product->name }}</h3>

        <p class="tabular mt-2 text-lg font-bold text-[#1d4ed8]">
            {{ $product->price_rupiah }}<span class="text-xs font-medium text-slate-600">/bulan</span>
        </p>

        <p class="mt-3 grow text-sm leading-relaxed text-slate-600">{{ $product->summary }}</p>

        <button type="button" data-modal-open="detail-{{ $product->id }}"
                class="btn btn-outline mt-5 w-full">
            Lihat Detail
        </button>
    </div>
</article>
