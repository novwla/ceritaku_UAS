<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Novel', 'Cerpen', 'Komik', 'Pengembangan Diri', 'Teknologi'];
        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}