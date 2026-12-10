<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('esurat.seed_admin.username');
        $nama = config('esurat.seed_admin.name');
        $password = config('esurat.seed_admin.password');

        // Kalau akun sudah ada, jangan reset password.
        if (User::where('username', $username)->exists()) {
            return;
        }

        if (!$password || strlen($password) < 12) {
            throw new RuntimeException(
                'Password admin belum diatur atau kurang dari 12 karakter. Periksa ESURAT_SEED_ADMIN_PASSWORD di .env.'
            );
        }

        User::create([
            'username' => $username,
            'nama_lengkap' => $nama,
            'password' => $password,
            'role' => 'admin',
        ]);
    }
}