<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun admin bawaan untuk mengelola katalog.
     * Ganti email dan password ini sebelum aplikasi dipakai sungguhan.
     */
    public const ADMIN_EMAIL = 'admin@mygadget.test';

    public const ADMIN_PASSWORD = 'password';

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => self::ADMIN_EMAIL],
            [
                'name' => 'Admin MyGadget',
                'password' => Hash::make(self::ADMIN_PASSWORD),
            ]
        );

        $this->call(ProductSeeder::class);
    }
}
