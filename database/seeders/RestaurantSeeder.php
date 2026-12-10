<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            ['owner1@foodhub.test', 'Warung Nusantara',   'warung-nusantara',   'Masakan rumahan khas Nusantara dengan cita rasa autentik.', '/images/restoran/warungnusantara.png'],
            ['owner2@foodhub.test', 'Ayam Geprek Mantap', 'ayam-geprek-mantap', 'Ayam geprek renyah dengan sambal level pedas pilihan.',      '/images/restoran/ayamgeprek.png'],
            ['owner3@foodhub.test', 'Burger Kita',        'burger-kita',        'Burger dan kentang goreng dengan bahan segar setiap hari.',  '/images/restoran/cheeseburger.png'],
            ['owner4@foodhub.test', 'Kopi & Manis',       'kopi-manis',         'Kopi, minuman segar, dan dessert untuk menemani harimu.',    '/images/restoran/cafe.png'],
        ];

        foreach ($restaurants as [$ownerEmail, $name, $slug, $description, $image]) {
            $owner = User::where('email', $ownerEmail)->first();

            Restaurant::create([
                'user_id'     => $owner->id,
                'name'        => $name,
                'slug'        => $slug,
                'description' => $description,
                'address'     => 'Jl. Raya ' . $name . ' No. ' . rand(1, 50) . ', Surabaya',
                'phone'       => '0313' . rand(1000000, 9999999),
<<<<<<< Updated upstream
                'image'       => $image,
=======
                'image'       => '/images/restaurants/' . $slug . '.jpg',
>>>>>>> Stashed changes
                'is_open'     => true,
            ]);
        }
    }
}