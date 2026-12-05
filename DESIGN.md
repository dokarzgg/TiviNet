# DESIGN.md - Nordic Signal (Tivinet)

## Identity & Personality
- **Brand:** Tivi Internet (Tivinet) - Layanan Internet WiFi
- **Direction:** Nordic Signal (Opsi A, disetujui pengguna)
- **Personality:** Modern minimalis, presisi teknis, terang, tenang, dan mudah dipindai layaknya operator jaringan fiber modern.
- **Dial:** `ENERGY 1 / RHYTHM 2 / MOTION 1`

## Color Palette (R-29: 2 Core + 1 Accent)
- **Core 1 (Deep Navy Ink):** `#0B1F3A` - Teks utama, heading, sidebar admin, serta banner CTA kontras tinggi.
- **Core 2 (Crisp White & Soft Ice):** `#FFFFFF` (permukaan kartu/tabel/form) dan `#F8FAFC` (kanvas halaman).
- **Single Accent (Signal Cobalt):** `#1D4ED8` (hover `#1E40AF`) - Hanya untuk tombol aksi utama, indikator menu aktif, dan ring fokus; tint ringan `#EFF6FF` untuk hover baris atau penanda aktif halus.
- **Neutral Hairlines & Supporting Ink:** `#E2E8F0` (garis pemisah 1px), `#475569` (teks pendukung dengan rasio kontras ~7.5:1 di atas putih, memenuhi WCAG AA).
- **Semantic Status:** Hijau `#166534` di `#DCFCE7` (sukses/publish/aktif), Kuning `#92400E` di `#FEF3C7` (draft), Merah `#B91C1C` di `#FEE2E2` (error/hapus), WhatsApp `#16A34A` hanya untuk tombol/ikon WhatsApp.

## Typography (R-06)
- **Typeface:** `Plus Jakarta Sans Variable` (`@fontsource-variable/plus-jakarta-sans`) dengan fallback sistem sans. Dipilih karena geometris, bersih, dan sangat terbaca untuk angka kecepatan Mbps, harga Rupiah, dan antarmuka berbahasa Indonesia.
- **Numerals:** `font-variant-numeric: tabular-nums` pada angka kecepatan Mbps, harga paket, nomor tabel, dan ringkasan angka dashboard agar sejajar secara vertikal.
- **Labels:** Tanpa uppercase dengan `tracking-widest` berlebih; memakai sentence case atau tracking halus (`0.04em`).

## Radius & Elevation Hierarchy (R-11, R-12)
- **Status badge / chip:** `6px` (`rounded-md`)
- **Buttons & form inputs:** `8px` (`rounded-lg`)
- **Cards, tables, modals:** `12px` (`rounded-xl`)
- **Elevation:** Permukaan standar memakai garis tepi datar `1px solid #E2E8F0` tanpa drop shadow. Shadow (`shadow-xl`) hanya dipakai pada `<dialog>` modal dan popover WhatsApp yang mengambang di atas halaman.

## Layout & Rhythm (R-05)
- **Public Home:** Hero asimetris bersih di atas kanvas terang (`#F8FAFC`) dengan daftar paket aktif langsung dari database di kolom kanan (menggantikan ilustrasi ponsel/awan/orbit), diikuti grid 5 paket ber-strip indikator kecepatan, blok keunggulan editorial 2-kolom tanpa kartu seragam, alur pemasangan 4-langkah dengan pemisah garis tipis, 3 artikel terbaru, dan CTA blok navy.
- **Public Subpages & Admin:** Header halaman ringkas dengan breadcrumb bersih (tanpa gelombang SVG/blur), panel admin sidebar gelap `#0B1F3A` dengan area kerja `#F8FAFC` dan kartu tabel `#FFFFFF` ber-border tipis.

## Motion & States (R-19, R-27, R-32)
- **Motion:** Transisi CSS halus `150ms` untuk hover/focus saja; tanpa animasi melayang, memantul, atau denyut berulang.
- **States:** Seluruh daftar memiliki empty state; seluruh form memiliki error state (`@error`) serta loading state (`Memproses...` + tombol nonaktif saat submit).
- **Keyboard & Touch:** Indikator `focus-visible` `2px solid #1D4ED8` pada seluruh elemen interaktif dan tinggi target sentuh minimal `44px` di layar mobile.
