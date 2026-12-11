<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // SAYURAN
            [
                'category' => 'Sayuran',
                'name' => 'Bayam Hijau',
                'description' => 'Bayam hijau segar pilihan untuk kebutuhan memasak.',
                'price' => 5000,
                'stock' => 30,
            ],
            [
                'category' => 'Sayuran',
                'name' => 'Wortel',
                'description' => 'Wortel segar dengan kualitas pilihan.',
                'price' => 12000,
                'stock' => 25,
            ],
            [
                'category' => 'Sayuran',
                'name' => 'Kangkung',
                'description' => 'Kangkung segar cocok untuk tumisan.',
                'price' => 4000,
                'stock' => 35,
            ],

            // BUAH-BUAHAN
            [
                'category' => 'Buah-buahan',
                'name' => 'Apel',
                'description' => 'Apel segar dan manis untuk konsumsi keluarga.',
                'price' => 25000,
                'stock' => 20,
            ],
            [
                'category' => 'Buah-buahan',
                'name' => 'Jeruk',
                'description' => 'Jeruk segar dengan rasa manis dan sedikit asam.',
                'price' => 18000,
                'stock' => 25,
            ],
            [
                'category' => 'Buah-buahan',
                'name' => 'Pisang',
                'description' => 'Pisang pilihan untuk camilan sehari-hari.',
                'price' => 15000,
                'stock' => 20,
            ],

            // SEMBAKO
            [
                'category' => 'Sembako',
                'name' => 'Beras Premium',
                'description' => 'Beras pilihan untuk kebutuhan rumah tangga.',
                'price' => 75000,
                'stock' => 40,
            ],
            [
                'category' => 'Sembako',
                'name' => 'Minyak Goreng',
                'description' => 'Minyak goreng untuk kebutuhan memasak.',
                'price' => 18000,
                'stock' => 30,
            ],
            [
                'category' => 'Sembako',
                'name' => 'Gula Pasir',
                'description' => 'Gula pasir untuk kebutuhan dapur.',
                'price' => 17000,
                'stock' => 30,
            ],

            // BUMBU DAPUR
            [
                'category' => 'Bumbu Dapur',
                'name' => 'Bawang Merah',
                'description' => 'Bawang merah segar untuk berbagai masakan.',
                'price' => 35000,
                'stock' => 20,
            ],
            [
                'category' => 'Bumbu Dapur',
                'name' => 'Bawang Putih',
                'description' => 'Bawang putih pilihan untuk bumbu masakan.',
                'price' => 40000,
                'stock' => 20,
            ],
            [
                'category' => 'Bumbu Dapur',
                'name' => 'Cabai Merah',
                'description' => 'Cabai merah segar untuk kebutuhan memasak.',
                'price' => 45000,
                'stock' => 15,
            ],
        ];

        foreach ($products as $item) {

            $category = Category::where('name', $item['category'])->firstOrFail();

            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
