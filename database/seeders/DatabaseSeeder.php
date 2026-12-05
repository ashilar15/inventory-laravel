<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun demo untuk portofolio (password dummy, bukan untuk production)
        $akunDemo = [
            ['name' => 'Admin Demo', 'email' => 'admin@demo.test', 'role' => 'admin'],
            ['name' => 'User Demo', 'email' => 'user@demo.test', 'role' => 'user'],
        ];

        foreach ($akunDemo as $akun) {
            $user = User::firstOrNew(['email' => $akun['email']]);

            $user->forceFill([
                'name' => $akun['name'],
                'password' => Hash::make('password'),
                'role' => $akun['role'],
                'email_verified_at' => now(),
            ])->save();
        }
    }
}