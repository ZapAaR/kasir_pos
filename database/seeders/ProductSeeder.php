<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Gorengan
            [
                'category' => 'Gorengan',
                'name' => 'Bakwan',
                'description' => 'Bakwan sayur renyah.',
                'cost_price' => 1000,
                'selling_price' => 2000,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Gorengan',
                'name' => 'Tempe Goreng',
                'description' => 'Tempe goreng gurih.',
                'cost_price' => 1000,
                'selling_price' => 2000,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Gorengan',
                'name' => 'Tahu Isi',
                'description' => 'Tahu isi sayuran.',
                'cost_price' => 1500,
                'selling_price' => 2500,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Gorengan',
                'name' => 'Pisang Goreng',
                'description' => 'Pisang goreng renyah.',
                'cost_price' => 1500,
                'selling_price' => 2500,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],

            // Kue Basah
            [
                'category' => 'Kue Basah',
                'name' => 'Lemper',
                'description' => 'Lemper ketan isi ayam.',
                'cost_price' => 2000,
                'selling_price' => 3000,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Kue Basah',
                'name' => 'Onde-onde',
                'description' => 'Onde-onde isi kacang hijau.',
                'cost_price' => 1500,
                'selling_price' => 2500,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Kue Basah',
                'name' => 'Pastel',
                'description' => 'Pastel isi sayuran.',
                'cost_price' => 2000,
                'selling_price' => 3000,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'category' => 'Kue Basah',
                'name' => 'Risoles',
                'description' => 'Risoles isi sayuran.',
                'cost_price' => 2000,
                'selling_price' => 3000,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],

            // Minuman
            [
                'category' => 'Minuman',
                'name' => 'Es Teh',
                'description' => 'Es teh manis.',
                'cost_price' => 2000,
                'selling_price' => 3000,
                'minimum_stock' => 5,
                'unit' => 'cup',
                'is_active' => true,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Air Mineral',
                'description' => 'Air mineral kemasan.',
                'cost_price' => 2000,
                'selling_price' => 3000,
                'minimum_stock' => 5,
                'unit' => 'botol',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where(
                'name',
                $productData['category']
            )->firstOrFail();

            unset($productData['category']);

            Product::firstOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                ],
                [
                    ...$productData,
                    'stock' => 0,
                ]
            );
        }
    }
}
