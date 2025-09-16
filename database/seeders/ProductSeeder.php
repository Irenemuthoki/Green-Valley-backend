<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create(['name' => 'Fresh Carrots', 'price' => 100, 'unit' => 'kg', 'icon' => '🥕']);
        Product::create(['name' => 'Organic Tomatoes', 'price' => 150, 'unit' => 'kg', 'icon' => '🍅']);
        Product::create(['name' => 'Spinach Bundle', 'price' => 50, 'unit' => 'bundle', 'icon' => '🥬']);
        Product::create(['name' => 'Sweet Potatoes', 'price' => 120, 'unit' => 'kg', 'icon' => '🍠']);
        Product::create(['name' => 'Green Maize', 'price' => 80, 'unit' => 'piece', 'icon' => '🌽']);
        Product::create(['name' => 'Kale (Sukuma Wiki)', 'price' => 40, 'unit' => 'bundle', 'icon' => '🥦']);
        Product::create(['name' => 'Mangoes', 'price' => 60, 'unit' => 'piece', 'icon' => '🥭']);
        Product::create(['name' => 'Passion Fruits', 'price' => 200, 'unit' => 'kg', 'icon' => '🍈']);
    }
}
