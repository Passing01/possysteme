<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Boissons', 'description' => 'Boissons diverses'],
            ['name' => 'Snacks', 'description' => 'Chips, biscuits, etc.'],
            ['name' => 'Produits Laitiers', 'description' => 'Lait, yaourt, fromage'],
            ['name' => 'Hygiène', 'description' => 'Produits d\'hygiène personnelle'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
