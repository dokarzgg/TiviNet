<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Mengisi profil perusahaan awal dari config/company.php agar dapat dikelola admin.
     */
    public function run(): void
    {
        if (CompanyProfile::query()->exists()) {
            return;
        }

        CompanyProfile::create([
            'name'             => config('company.name', 'Tivi Internet'),
            'short_name'       => config('company.short_name', 'Tivi'),
            'tagline'          => config('company.tagline', 'Internet WiFi cepat, stabil, dan terjangkau untuk rumah & usaha Anda'),
            'description'      => 'Tivi Internet (Tivinet) adalah penyedia layanan internet yang menghadirkan koneksi WiFi cepat, stabil, dan terjangkau untuk rumah tangga, kos-kosan, pelaku usaha, hingga perkantoran.',
            'vision'           => 'Menjadi penyedia layanan internet yang dipercaya masyarakat dan pelaku usaha, dengan koneksi yang cepat, stabil, dan terjangkau.',
            'mission'          => implode("\n", [
                'Menyediakan paket internet WiFi yang beragam sesuai kebutuhan pelanggan.',
                'Menjaga kualitas koneksi yang stabil dan dapat diandalkan.',
                'Memberikan pemasangan dan layanan bantuan yang cepat dan ramah.',
                'Mempermudah pendaftaran melalui website dan WhatsApp.',
            ]),
            'address'          => config('company.address', 'Universitas Pamulang (Unpam), Tangerang Selatan, Banten'),
            'maps_url'         => config('company.maps_url'),
            'phone'            => config('company.whatsapp_display', '0822748399'),
            'whatsapp'         => config('company.whatsapp', '62822748399'),
            'whatsapp_display' => config('company.whatsapp_display', '0822748399'),
            'email'            => config('company.email', 'info@tivi.example'),
            'hours'            => config('company.hours', 'Setiap hari, 08.00 - 21.00 WIB'),
            'instagram'        => 'https://instagram.com/tivinet.id',
            'facebook'         => 'https://facebook.com/tivinet.id',
            'tiktok'           => null,
            'youtube'          => null,
        ]);
    }
}
