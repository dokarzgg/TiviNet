<footer class="border-t border-slate-200 bg-[#0b1f3a] pt-14 text-slate-200">
    <div class="container-x">
        <div class="grid gap-10 pb-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="mb-4 flex items-center gap-2.5">
                    @include('partials.logo', ['uid' => 'ftr', 'size' => 36, 'variant' => 'light'])
                    <strong class="text-lg font-bold text-white">{{ $company->name }}</strong>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-slate-300">
                    {{ $company->tagline }}. Pilih paket sesuai kebutuhan, daftar online, dan teknisi kami siap memasang di lokasi Anda.
                </p>

                @if (count($company->social_links))
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($company->social_links as $label => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener"
                               class="rounded-md border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:border-slate-500 hover:bg-white/10 hover:text-white">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-3">
                <h2 class="mb-4 text-sm font-bold uppercase tracking-wider text-white">Navigasi</h2>
                <ul class="grid gap-2.5 text-sm">
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('home') }}">Beranda</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('products.index') }}">Produk</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('articles.index') }}">Artikel</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('galleries.index') }}">Galeri</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('contact') }}">Kontak</a></li>
                    <li><a class="text-slate-300 transition hover:text-white" href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="mb-4 text-sm font-bold uppercase tracking-wider text-white">Kontak</h2>
                <ul class="grid gap-3 text-sm text-slate-300">
                    <li class="flex gap-2.5">
                        <i class="bi bi-geo-alt mt-0.5 text-slate-300"></i>
                        <span>
                            {{ $company->address }}
                            @if ($company->maps_url)
                                <a href="{{ $company->maps_url }}" target="_blank" rel="noopener" class="mt-0.5 block font-semibold text-white underline decoration-slate-500 hover:decoration-white">Lihat di Google Maps</a>
                            @endif
                        </span>
                    </li>
                    <li class="flex gap-2.5">
                        <i class="bi bi-whatsapp mt-0.5 text-slate-300"></i>
                        <a class="font-medium text-white hover:underline" href="https://wa.me/{{ $company->whatsapp }}" target="_blank" rel="noopener">{{ $company->whatsapp_display }}</a>
                    </li>
                    <li class="flex gap-2.5">
                        <i class="bi bi-envelope mt-0.5 text-slate-300"></i>
                        <span>{{ $company->email }}</span>
                    </li>
                    @if ($company->hours)
                        <li class="flex gap-2.5"><i class="bi bi-clock mt-0.5 text-slate-300"></i><span>{{ $company->hours }}</span></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-2 border-t border-slate-800 py-5 text-xs text-slate-300 md:flex-row">
            <span>&copy; {{ date('Y') }} {{ $company->name }}. Hak cipta dilindungi.</span>
            <span>Penyedia layanan internet WiFi</span>
        </div>
    </div>
</footer>
