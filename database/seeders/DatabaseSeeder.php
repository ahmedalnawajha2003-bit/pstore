<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed test products
        Product::create([
            'name' => 'Laptop',
            'description' => 'High performance laptop',
            'price' => 999.99,
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Wireless mouse',
            'price' => 29.99,
            'stock' => 200,
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard',
            'price' => 79.99,
            'stock' => 100,
        ]);

        Product::create([
            'name' => 'Monitor',
            'description' => '27 inch 4K monitor',
            'price' => 299.99,
            'stock' => 30,
        ]);

        Product::create([
            'name' => 'USB Hub',
            'description' => '7 port USB hub',
            'price' => 39.99,
            'stock' => 150,
        ]);
    }
}
