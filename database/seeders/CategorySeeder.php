<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Peralatan elektronik kantor.',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Perabot dan perlengkapan furnitur kantor.',
            ],
            [
                'name' => 'Alat Tulis Kantor',
                'description' => 'Perlengkapan alat tulis dan administrasi.',
            ],
            [
                'name' => 'Peralatan Kebersihan',
                'description' => 'Peralatan untuk menjaga kebersihan kantor.',
            ],
            [
                'name' => 'Perlengkapan Operasional',
                'description' => 'Perlengkapan pendukung kegiatan operasional.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
