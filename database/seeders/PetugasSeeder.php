<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'petugas@inventaris.test'],
            [
                'name' => 'Petugas Inventaris',
                'password' => 'Petugas12345!',
                'role' => 'petugas',
            ]
        );
    }
}