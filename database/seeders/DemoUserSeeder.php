<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun demo dari DEMO_EMAIL dan DEMO_PASSWORD di .env.
 * Kredensial tidak pernah ditulis di kode; bila salah satu kosong, lewati.
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) config('demo.email'));
        $password = (string) config('demo.password');

        if ($email === '' || $password === '') {
            $this->command?->warn('Akun demo dilewati: DEMO_EMAIL / DEMO_PASSWORD belum diisi di .env.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Demo User',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info("Akun demo siap: {$user->email}");
    }
}
