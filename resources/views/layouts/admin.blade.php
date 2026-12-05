<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1f3a">
    <title>@yield('title', 'Dashboard') - Admin {{ $company->name ?? config('company.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cloud text-slate-800">
    @php
        $navItem = fn (bool $active) => 'flex min-h-[42px] items-center gap-3 rounded-lg px-3.5 py-2 text-sm font-semibold transition ' . ($active
            ? 'bg-[#1d4ed8] text-white'
            : 'text-slate-300 hover:bg-white/10 hover:text-white');
    @endphp

    <div class="flex min-h-screen">
        {{-- Backdrop sidebar untuk layar mobile --}}
        <div id="adminBackdrop" class="fixed inset-0 z-40 hidden bg-[#0b1f3a]/60 lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar Navigasi Admin --}}
        <aside id="adminSidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-68 -translate-x-full flex-col border-r border-slate-800 bg-[#0b1f3a] text-white transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex items-center justify-between border-b border-slate-800 px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-white">
                    @include('partials.logo', ['uid' => 'adm', 'size' => 32, 'variant' => 'light'])
                    <span>{{ $company->short_name ?? 'Tivi' }}<span class="text-slate-300">Admin</span></span>
                </a>
                <button type="button" id="adminSidebarClose" aria-label="Tutup menu admin"
                        class="inline-flex size-10 items-center justify-center rounded-lg text-lg text-slate-300 hover:bg-white/10 hover:text-white lg:hidden">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <nav aria-label="Menu administrator" class="flex-1 space-y-1 overflow-y-auto px-3.5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="{{ $navItem(request()->routeIs('admin.dashboard')) }}">
                    <i class="bi bi-speedometer2 text-base"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.company-profile.index') }}" class="{{ $navItem(request()->routeIs('admin.company-profile.*')) }}">
                    <i class="bi bi-building text-base"></i>
                    <span>Profil Perusahaan</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="{{ $navItem(request()->routeIs('admin.articles.*')) }}">
                    <i class="bi bi-newspaper text-base"></i>
                    <span>Artikel / Berita</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ $navItem(request()->routeIs('admin.products.*')) }}">
                    <i class="bi bi-router text-base"></i>
                    <span>Produk / Layanan</span>
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="{{ $navItem(request()->routeIs('admin.galleries.*')) }}">
                    <i class="bi bi-images text-base"></i>
                    <span>Galeri</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="{{ $navItem(request()->routeIs('admin.reports.*')) }}">
                    <i class="bi bi-file-earmark-pdf text-base"></i>
                    <span>Laporan PDF</span>
                </a>

                <div class="my-4 border-t border-slate-800 pt-4">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="flex min-h-[42px] items-center gap-3 rounded-lg px-3.5 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                        <i class="bi bi-box-arrow-up-right text-base"></i>
                        <span>Lihat Website Publik</span>
                    </a>
                </div>
            </nav>

            <div class="border-t border-slate-800 p-4">
                <div class="mb-3 flex items-center gap-3 rounded-lg border border-slate-800 bg-white/5 px-3 py-2.5">
                    <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md bg-[#1d4ed8] text-xs font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-300">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn w-full border border-slate-700 bg-transparent text-white hover:border-red-500 hover:bg-red-600">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white px-4 py-3.5 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" id="adminSidebarToggle" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu admin"
                                class="inline-flex size-11 items-center justify-center rounded-lg border border-slate-200 text-xl text-ink hover:bg-slate-100 lg:hidden">
                            <i class="bi bi-list"></i>
                        </button>
                        <div>
                            <h1 class="text-lg font-bold text-ink sm:text-xl">@yield('title', 'Dashboard')</h1>
                            @hasSection('subtitle')
                                <p class="text-xs text-slate-600 sm:text-sm">@yield('subtitle')</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden text-sm font-medium text-slate-600 sm:inline">
                            Halo, <strong class="text-ink">{{ auth()->user()->name }}</strong>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit" class="btn btn-outline hover:border-red-300 hover:bg-red-50 hover:text-red-700">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-2.5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                        <i class="bi bi-check-circle-fill text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                        <i class="bi bi-exclamation-triangle-fill text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Modal konfirmasi hapus terpusat untuk semua form hapus --}}
    <dialog id="confirmDeleteModal" class="modal max-w-md" aria-labelledby="confirmDeleteTitle">
        <div class="p-6">
            <div class="mb-5 flex items-start gap-3.5">
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-lg text-red-700">
                    <i class="bi bi-trash3"></i>
                </span>
                <div>
                    <h2 id="confirmDeleteTitle" class="text-base font-bold text-ink">Konfirmasi Hapus</h2>
                    <p id="confirmDeleteMessage" class="mt-1 text-sm text-slate-600">Apakah Anda yakin ingin menghapus data ini?</p>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="button" data-modal-close class="btn btn-outline">Batal</button>
                <button type="button" id="confirmDeleteAccept" class="btn bg-red-600 text-white hover:bg-red-700">Ya, Hapus</button>
            </div>
        </div>
    </dialog>
</body>
</html>
