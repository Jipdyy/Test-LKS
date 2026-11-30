<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'code');
        $fallbackId = Category::firstOrFail()->id;

        $codes = ['KAT-01', 'KAT-02', 'KAT-03', 'KAT-04'];
        $categoryIds = [];

        foreach ($codes as $code) {
            $categoryIds[$code] = $categories[$code] ?? $fallbackId;
        };

        $products = [
            [
                'sku' => 'PRD-001',
                'category_id' => $categoryIds['KAT-03'],
                'name' => 'Beras Ramos Super 5 Kg',
                'stock' => 25,
                'unit' => 'Karung',
                'purchase' => 62000,
                'selling' => 70000,
                'expired' => now()->addMonths(8)->toDateString(),
            ],
            [
                'sku' => 'PRD-002',
                'category_id' => $categoryIds['KAT-03'],
                'name' => 'Minyak Goreng Pouch 2 Liter',
                'stock' => 18,
                'unit' => 'Pack',
                'purchase' => 32000,
                'selling' => 36500,
                'expired' => now()->addMonths(10)->toDateString(),
            ],
            [
                'sku' => 'PRD-003',
                'category_id' => $categoryIds['KAT-02'],
                'name' => 'Air Mineral Botol 600 ml',
                'stock' => 4,
                'unit' => 'Botol',
                'purchase' => 2500,
                'selling' => 4000,
                'expired' => now()->addMonths(6)->toDateString(),
            ],
            [
                'sku' => 'PRD-004',
                'category_id' => $categoryIds['KAT-04'],
                'name' => 'Sabun Cuci Piring Jeruk Nipis 750 ml',
                'stock' => 3,
                'unit' => 'Botol',
                'purchase' => 11000,
                'selling' => 14500,
                'expired' => now()->addYear()->toDateString(),
            ],
            [
                'sku' => 'PRD-005',
                'category_id' => $categoryIds['KAT-04'],
                'name' => 'Deterjen Bubuk Konsentrat 800 gr',
                'stock' => 0,
                'unit' => 'Pack',
                'purchase' => 15000,
                'selling' => 18500,
                'expired' => now()->addMonths(9)->toDateString(),
            ],
            [
                'sku' => 'PRD-006',
                'category_id' => $categoryIds['KAT-01'],
                'name' => 'Roti Manis Cokelat Kemasan',
                'stock' => 12,
                'unit' => 'Pcs',
                'purchase' => 5000,
                'selling' => 7500,
                'expired' => now()->subDays(5)->toDateString(),
            ],
            [
                'sku' => 'PRD-007',
                'category_id' => $categoryIds['KAT-01'],
                'name' => 'Biskuit Kelapa Kaleng',
                'stock' => 14,
                'unit' => 'Box',
                'purchase' => 24000,
                'selling' => 29500,
                'expired' => now()->addMonths(7)->toDateString(),
            ],
            [
                'sku' => 'PRD-008',
                'category_id' => $categoryIds['KAT-02'],
                'name' => 'Teh Kotak Melati 250 ml',
                'stock' => 20,
                'unit' => 'Pcs',
                'purchase' => 3200,
                'selling' => 4500,
                'expired' => now()->addMonths(5)->toDateString(),
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                [
                    'category_id' => $product['category_id'],
                    'name' => $product['name'],
                    'stock' => $product['stock'],
                    'unit' => $product['unit'],
                    'purchase' => $product['purchase'],
                    'selling' => $product['selling'],
                    'expired' => $product['expired'],
                ]
            );
        }
    }
}
