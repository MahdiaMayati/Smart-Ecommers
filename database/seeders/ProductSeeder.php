<?php

// database/seeders/ProductSeeder.php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // استيراد نموذج المنتج

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🌟 تأكد أن category_id=1 موجود بالفعل في قاعدة البيانات 🌟
        Product::create([
            'name' => 'sohol',
            'quantity' => 10,
            'min_stock' => 2,
            'price' => 100.00,
            'history' => 'Initial',
            'category_id' => 1
        ]);

        Product::create([
            'name' => 'layo',
            'quantity' => 15,
            'min_stock' => 5,
            'price' => 500.00,
            'history' => 'Initial ',
            'category_id' => 1

        ]);

         Product::create([
            'name' => 'riz',
            'quantity' => 15,
            'min_stock' => 5,
            'price' => 500.00,
            'history' => 'Initial ',
            'category_id' => 1

        ]);
    }
}
