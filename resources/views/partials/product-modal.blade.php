{{-- Popup detail paket. Param: $product. Tombol "Pasang Sekarang" -> langsung buka formulir pendaftaran. --}}
@php($g = $product->card_gradient)
<dialog id="detail-{{ $product->id }}" class="modal" aria-labelledby="detail-title-{{ $product->id }}">
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="h-2 w-full shrink-0" style="{{ $g['style'] }}" aria-hidden="true"></div>
        <div class="relative border-b border-slate-200 bg-white px-6 py-5">
            <button type="button" data-modal-close aria-label="Tutup"
                    class="absolute right-4 top-4 inline-flex size-9 items-center justify-center rounded-lg text-lg text-slate-600 hover:bg-slate-100 hover:text-ink">
                <i class="bi bi-x-lg"></i>
            </button>
            <span class="mb-2 inline-block rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $product->category_label }}</span>
            <h2 id="detail-title-{{ $product->id }}" class="text-xl font-bold text-ink">{{ $product->name }}</h2>
            <div class="tabular mt-1 text-4xl font-bold tracking-tight text-ink">
                {{ $product->speed_mbps }}<span class="ml-1 text-base font-semibold text-slate-600">Mbps</span>
            </div>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="mb-4 h-40 w-full rounded-lg border border-slate-200 object-cover">
            @endif

            <p class="tabular mb-4 text-2xl font-bold text-[#1d4ed8]">{{ $product->price_rupiah }}<small class="text-sm font-medium text-slate-600">/bulan</small></p>

            <h3 class="mb-1 text-sm font-bold text-ink">Deskripsi</h3>
            <p class="muted mb-5 text-sm leading-relaxed">{{ $product->description }}</p>

            @if (! empty($product->features))
                <h3 class="mb-2.5 text-sm font-bold text-ink">Yang Anda dapatkan</h3>
                <ul class="grid gap-2 text-sm text-slate-700">
                    @foreach ($product->features as $feature)
                        <li class="flex gap-2.5"><i class="bi bi-check2 text-base font-bold text-[#1d4ed8]"></i><span>{{ $feature }}</span></li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="grid gap-2 border-t border-slate-200 bg-slate-50 p-5">
            <button type="button" class="btn btn-primary btn-lg w-full" data-modal-open="installModal" data-product-id="{{ $product->id }}">
                Pasang Sekarang
            </button>
            <button type="button" class="btn btn-ghost w-full" data-modal-close>Tutup</button>
        </div>
    </div>
</dialog>
