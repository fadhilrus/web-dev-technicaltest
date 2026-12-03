<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Laptop ASUS VivoBook',
                'description' => 'Laptop untuk kebutuhan kerja dan kuliah.',
                'price' => 7500000,
                'stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mouse Logitech M170',
                'description' => 'Mouse wireless dengan desain ergonomis.',
                'price' => 125000,
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Keyboard Mechanical',
                'description' => 'Keyboard mechanical untuk produktivitas.',
                'price' => 450000,
                'stock' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Monitor Samsung 24 Inch',
                'description' => 'Monitor LED Full HD 24 inci.',
                'price' => 1800000,
                'stock' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Headset JBL',
                'description' => 'Headset dengan kualitas suara jernih.',
                'price' => 350000,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}