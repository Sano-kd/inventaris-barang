<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('demo_accounts.petugas_password');

        if (!is_string($password) || $password === '') {
            throw new \RuntimeException(
                'DEMO_PETUGAS_PASSWORD harus diatur di file .env.'
            );
        }

        User::updateOrCreate(
            ['email' => 'petugas@inventaris.test'],
            [
                'name' => 'Petugas Inventaris',
                'password' => $password,
                'role' => 'petugas',
            ]
        );
    }
}