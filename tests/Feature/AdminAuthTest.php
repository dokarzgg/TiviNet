<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_mengakses_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/articles')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/galleries')->assertRedirect('/login');
        $this->get('/admin/company-profile')->assertRedirect('/login');
        $this->get('/admin/reports')->assertRedirect('/login');
    }

    public function test_user_non_admin_ditolak_mengakses_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_seeder_admin_menyimpan_password_hash(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertNotSame('password123', $admin->password);
        $this->assertTrue(Hash::check('password123', $admin->password));
    }

    public function test_validasi_form_login_berjalan(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'bukan-email', 'password' => ''])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->seed(AdminSeeder::class);

        $this->from('/login')
            ->post('/login', [
                'email'    => 'admin@example.com',
                'password' => 'salah-banget',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_non_admin_tidak_bisa_login_ke_panel_admin(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'password' => 'password123',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email'    => $user->email,
                'password' => 'password123',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_berhasil_login_dan_logout(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/login', [
            'email'    => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Administrator Tivinet');

        $this->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
