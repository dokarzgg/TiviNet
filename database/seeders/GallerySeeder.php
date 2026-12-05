<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Mengisi data contoh galeri kegiatan & perangkat layanan Tivinet.
     */
    public function run(): void
    {
        $items = [
            [
                'title'       => 'Instalasi Router WiFi Rumahan',
                'category'    => 'Instalasi',
                'description' => 'Pemasangan router dan perapihan jalur kabel di ruang keluarga pelanggan.',
                'file'        => 'galeri-1.png',
            ],
            [
                'title'       => 'Penarikan Kabel Fiber Optik',
                'category'    => 'Infrastruktur',
                'description' => 'Distribusi jalur kabel fiber optik dari tiang ODP menuju titik masuk bangunan.',
                'file'        => 'galeri-2.png',
            ],
            [
                'title'       => 'Pengujian Kecepatan Koneksi',
                'category'    => 'Quality Check',
                'description' => 'Pengecekan kecepatan unduh, unggah, dan latensi setelah perangkat aktif.',
                'file'        => 'galeri-3.png',
            ],
            [
                'title'       => 'Perangkat ONT Dual-Band',
                'category'    => 'Perangkat',
                'description' => 'Konfigurasi SSID 2.4 GHz dan 5 GHz untuk cakupan sinyal ruangan.',
                'file'        => 'galeri-4.png',
            ],
            [
                'title'       => 'Dukungan Koneksi Area UMKM',
                'category'    => 'Bisnis & UMKM',
                'description' => 'Pemasangan jaringan WiFi stabil untuk kasir online dan tamu kafe.',
                'file'        => 'galeri-5.png',
            ],
            [
                'title'       => 'Pemeliharaan Berkala Jaringan',
                'category'    => 'Maintenance',
                'description' => 'Pemeriksaan redaman sinyal optik agar koneksi pelanggan tetap stabil.',
                'file'        => 'galeri-6.png',
            ],
        ];

        foreach ($items as $item) {
            $storagePath = 'galleries/' . $item['file'];
            $sourceFile = database_path('seeders/sample-images/' . $item['file']);

            if (File::exists($sourceFile) && ! Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->put($storagePath, File::get($sourceFile));
            }

            Gallery::updateOrCreate(
                ['title' => $item['title']],
                [
                    'category'    => $item['category'],
                    'description' => $item['description'],
                    'image'       => $storagePath,
                ]
            );
        }
    }
}
