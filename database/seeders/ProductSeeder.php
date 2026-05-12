<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {

        // Create random products
        Product::factory(20)->create();

        // Create specific ones
        Product::factory(5)->outOfStock()->create();
        Product::factory(3)->expensive()->create();
        Product::factory(4)->lowStock()->create();
        Product::factory(2)->inactive()->create();

        $this->command->info('✅ '.Product::count().' products created !');
        $this->command->info('📊 Report:');
        $this->command->info('   - In stock: '.Product::where('stock', '>', 0)->count());
        $this->command->info('   - Non in stock '.Product::where('stock', '=', 0)->count());
        $this->command->info('   - Enabled: '.Product::where('is_active', true)->count());
        $this->command->info('   - Disabled: '.Product::where('is_active', false)->count());
    }
}
