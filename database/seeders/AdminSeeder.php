<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun administrator bawaan dengan password ter-hash.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'              => 'Administrator Tivinet',
                'password'          => 'password123', // Otomatis di-hash oleh cast 'hashed' pada model User
                'is_admin'          => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
