<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
        'name'  => 'Laptop ASUS ROG',
        'price' => 15000000,
        'stock' => 10
    ]);

    Product::create([
        'name'  => 'Mouse Gaming Logitech',
        'price' => 500000,
        'stock' => 50
    ]);
    }
}
