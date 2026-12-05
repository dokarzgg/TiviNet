<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_melihat_halaman_laporan_dan_mencetak_pdf(): void
    {
        $this->seed([
            CompanyProfileSeeder::class,
            ProductSeeder::class,
        ]);

        $admin = User::factory()->admin()->create(['name' => 'Admin Laporan']);

        $this->actingAs($admin)
            ->get('/admin/reports')
            ->assertOk()
            ->assertSee('Pratinjau Data Laporan')
            ->assertSee('Tivi Lite');

        $response = $this->actingAs($admin)
            ->get('/admin/reports/products/pdf')
            ->assertOk();

        $this->assertSame('application/pdf', $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());

        $download = $this->actingAs($admin)
            ->get('/admin/reports/products/pdf?download=1')
            ->assertOk();

        $this->assertStringContainsString('attachment;', (string) $download->headers->get('content-disposition'));
    }
}
