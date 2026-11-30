<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'KAT-01',
                'name' => 'Makanan',
                'description' => 'Produk makanan',
            ],
            [
                'code' => 'KAT-02',
                'name' => 'Minuman',
                'description' => 'Produk minuman',
            ],
            [
                'code' => 'KAT-03',
                'name' => 'Sembako',
                'description' => 'Produk sembako',
            ],
            [
                'code' => 'KAT-04',
                'name' => 'Kebersihan',
                'description' => 'Produk kebersihan',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['code' => $category['code']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
