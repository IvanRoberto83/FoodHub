<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Nasi',      'nasi',      '/images/category/nasi.jpg'],
            ['Ayam',      'ayam',      '/images/category/ayam.jpg'],
            ['Mie',       'mie',       '/images/category/mie.jpg'],
            ['Fast Food', 'fast-food', '/images/category/fastfood.jpg'],
            ['Minuman',   'minuman',   '/images/category/minuman.jpg'],
            ['Dessert',   'dessert',   '/images/category/dessert.jpg'],
        ];

        foreach ($categories as [$name, $slug, $image]) {
            Category::create([
                'name'  => $name,
                'slug'  => $slug,
<<<<<<< Updated upstream
                'image' => $image,
=======
                'image' => '/images/categories/' . $slug . '.jpg',
>>>>>>> Stashed changes
            ]);
        }
    }
}