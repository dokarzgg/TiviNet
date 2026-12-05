<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_membaca_profil_perusahaan_dari_database(): void
    {
        CompanyProfile::create([
            'name'             => 'Tivinet Fiber Indonesia',
            'short_name'       => 'Tivi',
            'tagline'          => 'Koneksi Fiber Andal',
            'description'      => 'Deskripsi dinamis dari database.',
            'vision'           => 'Visi dinamis dari database.',
            'mission'          => "Misi dinamis pertama\nMisi dinamis kedua",
            'address'          => 'Jl. Raya Serpong No. 88',
            'maps_url'         => 'https://maps.google.com/?q=Serpong',
            'whatsapp'         => '628999888777',
            'whatsapp_display' => '08999888777',
            'email'            => 'cs@tivinet.test',
            'hours'            => 'Senin - Minggu, 08.00 - 20.00 WIB',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tivinet Fiber Indonesia')
            ->assertSee('08999888777');

        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Deskripsi dinamis dari database.')
            ->assertSee('Visi dinamis dari database.')
            ->assertSee('Misi dinamis pertama');

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Jl. Raya Serpong No. 88')
            ->assertSee('cs@tivinet.test');
    }

    public function test_produk_nonaktif_tidak_tampil_di_halaman_publik(): void
    {
        Product::create([
            'name'        => 'Paket Aktif',
            'slug'        => 'paket-aktif',
            'category'    => 'rumahan',
            'speed_mbps'  => 25,
            'price'       => 200000,
            'summary'     => 'Paket aktif publik.',
            'description' => 'Deskripsi paket aktif.',
            'status'      => 'aktif',
        ]);

        Product::create([
            'name'        => 'Paket Rahasia Nonaktif',
            'slug'        => 'paket-rahasia-nonaktif',
            'category'    => 'rumahan',
            'speed_mbps'  => 50,
            'price'       => 300000,
            'summary'     => 'Tidak boleh tampil.',
            'description' => 'Deskripsi paket nonaktif.',
            'status'      => 'nonaktif',
        ]);

        $this->get('/produk')
            ->assertOk()
            ->assertSee('Paket Aktif')
            ->assertDontSee('Paket Rahasia Nonaktif');
    }

    public function test_halaman_artikel_publik_hanya_menampilkan_status_publish(): void
    {
        $published = Article::create([
            'title'        => 'Panduan Mengatur Router',
            'slug'         => 'panduan-mengatur-router',
            'content'      => 'Isi lengkap panduan mengatur router di rumah agar sinyal merata.',
            'status'       => 'publish',
            'published_at' => now()->subDay(),
        ]);

        $draft = Article::create([
            'title'   => 'Artikel Draft Internal',
            'slug'    => 'artikel-draft-internal',
            'content' => 'Belum siap dipublikasikan ke pengunjung website.',
            'status'  => 'draft',
        ]);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Panduan Mengatur Router')
            ->assertDontSee('Artikel Draft Internal');

        $this->get("/artikel/{$published->slug}")
            ->assertOk()
            ->assertSee('Panduan Mengatur Router');

        $this->get("/artikel/{$draft->slug}")
            ->assertNotFound();
    }

    public function test_artikel_draft_yang_diubah_ke_publish_langsung_tampil_di_frontend(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::create([
            'user_id' => $admin->id,
            'title'   => 'Artikel Draft Awal',
            'slug'    => 'artikel-draft-awal',
            'content' => 'Konten artikel yang awalnya masih draft lalu dipublikasikan.',
            'status'  => 'draft',
        ]);

        $this->actingAs($admin)
            ->put("/admin/articles/{$article->id}", [
                'title'        => 'Artikel Sudah Dipublikasikan',
                'content'      => 'Konten artikel yang awalnya masih draft lalu dipublikasikan.',
                'status'       => 'publish',
                'published_at' => now()->addMinutes(10)->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect('/admin/articles');

        $this->get('/')
            ->assertOk()
            ->assertSee('Artikel Sudah Dipublikasikan');

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Artikel Sudah Dipublikasikan');
    }

    public function test_halaman_galeri_publik_menampilkan_data_dan_filter_kategori(): void
    {
        Gallery::create([
            'title'       => 'Instalasi Perangkat Baru',
            'category'    => 'Instalasi',
            'description' => 'Teknisi memasang perangkat.',
            'image'       => 'galleries/galeri-1.png',
        ]);

        Gallery::create([
            'title'       => 'Panel ODP Fiber',
            'category'    => 'Infrastruktur',
            'description' => 'Jalur distribusi optik.',
            'image'       => 'galleries/galeri-2.png',
        ]);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Instalasi Perangkat Baru')
            ->assertSee('Panel ODP Fiber');

        $this->get('/galeri?kategori=Instalasi')
            ->assertOk()
            ->assertSee('Instalasi Perangkat Baru')
            ->assertDontSee('Panel ODP Fiber');
    }

    public function test_route_fallback_storage_menyajikan_gambar_seeder_dan_menolak_path_traversal(): void
    {
        $this->get('/storage/galleries/galeri-1.png')->assertOk();
        $this->get('/storage/../.env')->assertNotFound();
    }
}
