<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices, gadgets, and accessories',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion apparel for men, women, and children',
            ],
            [
                'name' => 'Books',
                'description' => 'All types of books, novels, and educational materials',
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Furniture, decorations, and gardening tools',
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment and outdoor gear',
            ],
            [
                'name' => 'Beauty & Health',
                'description' => 'Cosmetics, skincare, and health products',
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Toys, board games, and video games',
            ],
            [
                'name' => 'Automotive',
                'description' => 'Car accessories and automotive parts',
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Groceries, snacks, and drinks',
            ],
            [
                'name' => 'Jewelry & Watches',
                'description' => 'Fine jewelry and luxury watches',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }

        $this->command->info('✅ 10 categories have been created successfully!');
    }
}
