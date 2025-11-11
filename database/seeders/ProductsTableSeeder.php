<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create();
    
        $categories = Category::all();
        
        for ($i = 0; $i < 50; $i++) {
            Product::create([
                'barcode' => $faker->unique()->ean13,
                'name' => $faker->word,
                'price' => $faker->numberBetween(100, 5000),
                'quantity' => $faker->numberBetween(10, 100),
                'status' => $faker->boolean(90),
                'category_id' => $categories->random()->id,
            ]);
        }
    }
}
