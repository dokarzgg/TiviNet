<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArticleSeeder extends Seeder
{
    /**
     * Mengisi artikel contoh bertema layanan internet WiFi & tips jaringan.
     */
    public function run(): void
    {
        $admin = User::where('is_admin', true)->first();

        $articles = [
            [
                'title'        => 'Cara Memilih Kecepatan WiFi yang Sesuai untuk Rumah dan Kos',
                'slug'         => 'cara-memilih-kecepatan-wifi-yang-sesuai-untuk-rumah-dan-kos',
                'excerpt'      => 'Panduan menentukan paket 10 Mbps hingga 100 Mbps berdasarkan jumlah perangkat dan aktivitas harian keluarga.',
                'content'      => "Memilih kecepatan internet sering kali membingungkan karena kebutuhan setiap rumah berbeda. Jika koneksi hanya dipakai 1 sampai 3 perangkat untuk browsing, chat, dan belajar online, paket 10 sampai 20 Mbps sudah cukup nyaman.\n\nUntuk keluarga dengan 5 hingga 8 perangkat yang aktif bersamaan (video call kerja, sekolah daring, dan streaming Full HD), kecepatan 30 sampai 50 Mbps membantu koneksi tetap lancar tanpa saling berebut bandwidth.\n\nSementara itu, rumah besar, konten kreator, atau penghobi game online disarankan memilih paket 100 hingga 150 Mbps agar unduhan besar dan live streaming tetap stabil sepanjang hari.",
                'sample_image' => 'artikel-1.png',
                'status'       => 'publish',
                'published_at' => now()->subDays(12),
            ],
            [
                'title'        => '5 Posisi Terbaik Meletakkan Router WiFi agar Sinyal Merata',
                'slug'         => '5-posisi-terbaik-meletakkan-router-wifi-agar-sinyal-merata',
                'excerpt'      => 'Penempatan router di titik tengah ruangan dan jauh dari halangan logam membantu jangkauan WiFi lebih optimal.',
                'content'      => "Kualitas sinyal WiFi di dalam rumah sangat dipengaruhi posisi router. Banyak pengguna meletakkan router di sudut rumah atau di dalam lemari tertutup sehingga sinyal melemah di kamar lain.\n\n1. Letakkan router di bagian tengah rumah dan di posisi agak tinggi (sekitar 1 sampai 1,5 meter).\n2. Hindari menaruh router di balik dinding beton tebal, cermin, atau dekat perangkat elektronik seperti microwave.\n3. Pastikan antena mengarah tegak atau sedikit menyilang untuk jangkauan ruangan bertingkat.\n\nJika rumah memiliki dua lantai atau area luas, konsultasikan dengan tim teknis kami saat survei pemasangan.",
                'sample_image' => 'artikel-2.png',
                'status'       => 'publish',
                'published_at' => now()->subDays(7),
            ],
            [
                'title'        => 'Perbedaan Band 2.4 GHz dan 5 GHz pada Router WiFi Modern',
                'slug'         => 'perbedaan-band-24-ghz-dan-5-ghz-pada-router-wifi-modern',
                'excerpt'      => 'Kenali fungsi masing-masing frekuensi agar penggunaan smartphone, laptop, dan smart TV semakin maksimal.',
                'content'      => "Router dual-band umumnya memancarkan dua nama jaringan sekaligus: 2.4 GHz dan 5 GHz. Keduanya memiliki karakter berbeda yang saling melengkapi.\n\nFrekuensi 2.4 GHz memiliki jangkauan lebih jauh dan lebih kuat menembus tembok, cocok untuk perangkat di kamar yang agak jauh atau perangkat smart home.\n\nSedangkan frekuensi 5 GHz menawarkan kecepatan lebih tinggi dan minim gangguan interferensi untuk jarak dekat hingga sedang, ideal untuk rapat online, bermain game, dan streaming 4K.",
                'sample_image' => 'artikel-3.png',
                'status'       => 'publish',
                'published_at' => now()->subDays(3),
            ],
            [
                'title'        => 'Persiapan Sebelum Teknisi Datang Memasang WiFi Baru',
                'slug'         => 'persiapan-sebelum-teknisi-datang-memasang-wifi-baru',
                'excerpt'      => 'Catatan singkat lokasi penempatan router dan sumber listrik sebelum jadwal instalasi dimulai.',
                'content'      => "Artikel draft ini berisi panduan persiapan pelanggan sebelum teknisi tiba di lokasi: penentuan titik colokan listrik terdekat, jalur kabel yang aman, serta penentuan nama SSID dan kata sandi WiFi yang mudah diingat penghuni rumah.",
                'sample_image' => 'artikel-4.png',
                'status'       => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($articles as $item) {
            $storagePath = 'articles/' . $item['sample_image'];
            $sourceFile = database_path('seeders/sample-images/' . $item['sample_image']);

            if (File::exists($sourceFile) && ! Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->put($storagePath, File::get($sourceFile));
            }

            Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id'      => $admin?->id,
                    'title'        => $item['title'],
                    'excerpt'      => $item['excerpt'],
                    'content'      => $item['content'],
                    'image'        => File::exists($sourceFile) ? $storagePath : null,
                    'status'       => $item['status'],
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
