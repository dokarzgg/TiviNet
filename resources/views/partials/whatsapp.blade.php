{{-- Tombol WhatsApp mengambang yang ringkas dan profesional (tanpa denyut/pita miring) --}}
@php($waLink = 'https://wa.me/' . $company->whatsapp . '?text=' . rawurlencode('Halo ' . $company->short_name . ', saya ingin bertanya tentang paket WiFi.'))
<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3" id="waWidget">
    <div id="waPopup" role="dialog" aria-label="Chat WhatsApp" hidden
         class="w-[min(21rem,calc(100vw-2rem))] animate-pop-in overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl [&[hidden]]:hidden">
        <div class="flex items-center gap-3 bg-[#0b1f3a] px-4 py-3.5 text-white">
            <span class="inline-flex size-9 items-center justify-center rounded-lg bg-[#1d4ed8] text-base"><i class="bi bi-wifi"></i></span>
            <div class="leading-tight">
                <strong class="text-sm font-bold">{{ $company->name }}</strong>
                <small class="block text-xs text-slate-300">Layanan pelanggan via WhatsApp</small>
            </div>
            <button type="button" id="waClose" aria-label="Tutup" class="ml-auto inline-flex size-8 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 hover:text-white"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="bg-slate-50 p-4">
            <div class="rounded-lg border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-700">
                Halo, ada yang bisa kami bantu seputar paket WiFi atau jadwal pemasangan baru?
            </div>
            @if ($company->hours)
                <p class="mt-2 text-xs text-slate-600">{{ $company->hours }}</p>
            @endif
        </div>
        <div class="border-t border-slate-200 p-4">
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-wa w-full">
                <i class="bi bi-whatsapp"></i> Mulai Chat ({{ $company->whatsapp_display }})
            </a>
        </div>
    </div>

    <button type="button" id="waFab" aria-label="Tanya via WhatsApp" aria-expanded="false" aria-controls="waPopup"
            class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-slate-200 bg-[#15803d] px-4 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:bg-[#166534]">
        <i class="bi bi-whatsapp text-lg"></i>
        <span>Tanya WhatsApp</span>
    </button>
</div>
