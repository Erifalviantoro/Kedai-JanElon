<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sayuran',
                'description' => 'Berbagai sayuran segar untuk kebutuhan sehari-hari.',
            ],
            [
                'name' => 'Buah-buahan',
                'description' => 'Berbagai buah segar dan berkualitas.',
            ],
            [
                'name' => 'Sembako',
                'description' => 'Kebutuhan pokok rumah tangga.',
            ],
            [
                'name' => 'Bumbu Dapur',
                'description' => 'Berbagai bumbu untuk kebutuhan memasak.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
