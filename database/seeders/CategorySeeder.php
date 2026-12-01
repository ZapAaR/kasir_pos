<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'name' => 'Gorengan',
                'description' => 'Aneka gorengan',
                'is_active' => true,
            ],
            [
                'name' => 'Kue Basah',
                'description' => 'Aneka kue basah tradisional',
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Aneka minuman',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
