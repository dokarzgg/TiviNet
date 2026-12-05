<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'tagline',
        'description',
        'vision',
        'mission',
        'address',
        'maps_url',
        'phone',
        'whatsapp',
        'whatsapp_display',
        'email',
        'hours',
        'logo',
        'instagram',
        'facebook',
        'tiktok',
        'youtube',
    ];

    /**
     * Mengambil data profil perusahaan dari database.
     * Jika tabel kosong atau belum tersedia, fallback ke config/company.php.
     */
    public static function current(): self
    {
        try {
            if (Schema::hasTable('company_profiles')) {
                $profile = static::query()->first();
                if ($profile) {
                    return $profile;
                }
            }
        } catch (Throwable) {
            // Abaikan error saat migrasi belum berjalan dan gunakan nilai default.
        }

        return new self([
            'name'             => config('company.name', 'Tivi Internet'),
            'short_name'       => config('company.short_name', 'Tivi'),
            'tagline'          => config('company.tagline', 'Internet WiFi cepat, stabil, dan terjangkau untuk rumah & usaha Anda'),
            'description'      => config('company.name', 'Tivi Internet') . ' adalah penyedia layanan internet yang menghadirkan koneksi WiFi cepat, stabil, dan terjangkau untuk rumah tangga, kos-kosan, pelaku usaha, hingga perkantoran.',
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
        ]);
    }

    /** URL logo perusahaan jika diunggah lewat admin. */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . ltrim($this->logo, '/')) : null;
    }

    /** Memecah teks misi per baris menjadi daftar untuk ditampilkan di halaman Tentang Kami. */
    public function getMissionItemsAttribute(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->mission) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }

    /** Daftar tautan media sosial yang sudah diisi saja. */
    public function getSocialLinksAttribute(): array
    {
        return array_filter([
            'Instagram' => $this->instagram,
            'Facebook'  => $this->facebook,
            'TikTok'    => $this->tiktok,
            'YouTube'   => $this->youtube,
        ]);
    }
}
