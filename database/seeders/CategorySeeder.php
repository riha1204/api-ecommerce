<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Novel',      'slug' => 'novel',      'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kamus',      'slug' => 'kamus',      'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}