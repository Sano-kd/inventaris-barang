<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('demo_accounts.admin_password');

        if (!is_string($password) || $password === '') {
            throw new \RuntimeException(
                'DEMO_ADMIN_PASSWORD harus diatur di file .env.'
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator',
                'password' => $password,
                'role' => 'admin',
            ]
        );
    }
}
