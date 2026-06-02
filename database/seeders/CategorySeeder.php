<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Doktrin & Alkitab',
            'Pelayanan',
            'Ibadah & Gereja',
            'Pemuridan & Spiritualitas',
            'Hubungan & Keluarga',
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}