<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->admin()->create(['name' => 'Admin Uji']);
    }

    private function fakePng(string $filename = 'sample.png'): UploadedFile
    {
        $bytes = file_get_contents(database_path('seeders/sample-images/artikel-1.png'));

        return UploadedFile::fake()->createWithContent($filename, $bytes);
    }

    public function test_dashboard_menampilkan_ringkasan_jumlah_data(): void
    {
        Article::create([
            'user_id' => $this->admin->id,
            'title'   => 'Artikel Uji Dashboard',
            'slug'    => 'artikel-uji-dashboard',
            'content' => str_repeat('Konten artikel uji dashboard. ', 3),
            'status'  => 'publish',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Admin Uji')
            ->assertSee('Artikel / Berita')
            ->assertSee('Produk / Paket WiFi')
            ->assertSee('Galeri')
            ->assertSee('Artikel Uji Dashboard');
    }

    public function test_crud_profil_perusahaan_termasuk_upload_dan_hapus_logo(): void
    {
        // Create
        $this->actingAs($this->admin)
            ->post('/admin/company-profile', [
                'name'             => 'Tivinet Nusantara',
                'short_name'       => 'Tivi',
                'tagline'          => 'Internet cepat dan stabil untuk semua',
                'description'      => 'Deskripsi lengkap Tivinet Nusantara.',
                'vision'           => 'Menjadi penyedia layanan internet terbaik.',
                'mission'          => "Layanan cepat\nHarga terjangkau",
                'address'          => 'Jl. Surya Kencana No. 1, Tangerang Selatan',
                'whatsapp'         => '6281234567890',
                'whatsapp_display' => '081234567890',
                'email'            => 'halo@tivinet.example',
                'logo'             => $this->fakePng('logo1.png'),
            ])
            ->assertRedirect('/admin/company-profile');

        $profile = CompanyProfile::firstOrFail();
        $firstLogo = $profile->logo;
        $this->assertNotNull($firstLogo);
        Storage::disk('public')->assertExists($firstLogo);

        // Update dengan logo baru -> logo lama terhapus
        $this->actingAs($this->admin)
            ->put("/admin/company-profile/{$profile->id}", [
                'name'             => 'Tivinet Fiber',
                'short_name'       => 'Tivi',
                'tagline'          => 'Internet Fiber Stabil',
                'description'      => 'Deskripsi baru Tivinet Fiber.',
                'vision'           => 'Visi baru perusahaan.',
                'mission'          => "Misi satu\nMisi dua",
                'address'          => 'Pamulang, Tangerang Selatan',
                'whatsapp'         => '6281234567890',
                'whatsapp_display' => '081234567890',
                'email'            => 'support@tivinet.example',
                'logo'             => $this->fakePng('logo2.png'),
            ])
            ->assertRedirect('/admin/company-profile');

        $profile->refresh();
        $this->assertSame('Tivinet Fiber', $profile->name);
        Storage::disk('public')->assertMissing($firstLogo);
        Storage::disk('public')->assertExists($profile->logo);

        $secondLogo = $profile->logo;

        // Delete -> record & logo terhapus
        $this->actingAs($this->admin)
            ->delete("/admin/company-profile/{$profile->id}")
            ->assertRedirect('/admin/company-profile');

        $this->assertDatabaseCount('company_profiles', 0);
        Storage::disk('public')->assertMissing($secondLogo);
    }

    public function test_crud_artikel_beserta_validasi_dan_upload_gambar(): void
    {
        // Validasi gagal jika judul/isi kosong atau file bukan gambar
        $this->actingAs($this->admin)
            ->from('/admin/articles/create')
            ->post('/admin/articles', [
                'title'   => '',
                'content' => 'pendek',
                'status'  => 'publish',
                'image'   => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect('/admin/articles/create')
            ->assertSessionHasErrors(['title', 'content', 'image']);

        // Store valid
        $this->actingAs($this->admin)
            ->post('/admin/articles', [
                'title'   => 'Tips WiFi Stabil di Rumah',
                'content' => 'Berikut adalah panduan lengkap agar jaringan WiFi rumah tetap stabil sepanjang hari.',
                'status'  => 'publish',
                'image'   => $this->fakePng('art1.png'),
            ])
            ->assertRedirect('/admin/articles');

        $article = Article::firstOrFail();
        $this->assertSame('tips-wifi-stabil-di-rumah', $article->slug);
        $oldImage = $article->image;
        Storage::disk('public')->assertExists($oldImage);

        // Pencarian di index
        $this->actingAs($this->admin)
            ->get('/admin/articles?q=Stabil')
            ->assertOk()
            ->assertSee('Tips WiFi Stabil di Rumah');

        // Update dengan gambar baru -> gambar lama terhapus
        $this->actingAs($this->admin)
            ->put("/admin/articles/{$article->id}", [
                'title'   => 'Tips WiFi Stabil Diperbarui',
                'content' => 'Konten artikel yang sudah diperbarui dengan penjelasan lengkap untuk pengguna rumah.',
                'status'  => 'publish',
                'image'   => $this->fakePng('art2.png'),
            ])
            ->assertRedirect('/admin/articles');

        $article->refresh();
        $this->assertSame('Tips WiFi Stabil Diperbarui', $article->title);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($article->image);
        $newImage = $article->image;

        // Delete -> gambar terhapus
        $this->actingAs($this->admin)
            ->delete("/admin/articles/{$article->id}")
            ->assertRedirect('/admin/articles');

        $this->assertDatabaseCount('articles', 0);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_crud_produk_beserta_upload_gambar(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/products', [
                'name'          => 'Tivi Express',
                'category'      => 'rumahan',
                'speed_mbps'    => 75,
                'price'         => 325000,
                'summary'       => 'Paket cepat untuk keluarga aktif.',
                'description'   => 'Paket 75 Mbps dengan koneksi stabil untuk seluruh rumah.',
                'features_text' => "Unlimited kuota\nGratis router",
                'status'        => 'aktif',
                'is_featured'   => '1',
                'image'         => $this->fakePng('prod1.png'),
            ])
            ->assertRedirect('/admin/products');

        $product = Product::firstOrFail();
        $this->assertSame(['Unlimited kuota', 'Gratis router'], $product->features);
        $oldImage = $product->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($this->admin)
            ->put("/admin/products/{$product->id}", [
                'name'          => 'Tivi Express Max',
                'category'      => 'streaming-gaming',
                'speed_mbps'    => 120,
                'price'         => 410000,
                'summary'       => 'Paket kencang untuk streaming 4K.',
                'description'   => 'Koneksi 120 Mbps stabil tanpa buffering.',
                'features_text' => "Unlimited kuota\nSupport gaming",
                'status'        => 'aktif',
                'image'         => $this->fakePng('prod2.png'),
            ])
            ->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame('Tivi Express Max', $product->name);
        $this->assertSame(120, $product->speed_mbps);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);
        $newImage = $product->image;

        $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect('/admin/products');

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_crud_galeri_beserta_validasi_dan_upload_gambar(): void
    {
        // Image wajib saat create galeri
        $this->actingAs($this->admin)
            ->from('/admin/galleries/create')
            ->post('/admin/galleries', ['title' => 'Foto Tanpa Gambar'])
            ->assertRedirect('/admin/galleries/create')
            ->assertSessionHasErrors('image');

        $this->actingAs($this->admin)
            ->post('/admin/galleries', [
                'title'       => 'Pemasangan Fiber Optik',
                'category'    => 'Instalasi',
                'description' => 'Dokumentasi pemasangan kabel optik pelanggan.',
                'image'       => $this->fakePng('gal1.png'),
            ])
            ->assertRedirect('/admin/galleries');

        $gallery = Gallery::firstOrFail();
        $oldImage = $gallery->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($this->admin)
            ->put("/admin/galleries/{$gallery->id}", [
                'title'       => 'Pemasangan Fiber Optik Baru',
                'category'    => 'Infrastruktur',
                'description' => 'Pembaruan keterangan dokumentasi.',
                'image'       => $this->fakePng('gal2.png'),
            ])
            ->assertRedirect('/admin/galleries');

        $gallery->refresh();
        $this->assertSame('Pemasangan Fiber Optik Baru', $gallery->title);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($gallery->image);
        $newImage = $gallery->image;

        $this->actingAs($this->admin)
            ->delete("/admin/galleries/{$gallery->id}")
            ->assertRedirect('/admin/galleries');

        $this->assertDatabaseCount('galleries', 0);
        Storage::disk('public')->assertMissing($newImage);
    }
}
