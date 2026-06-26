<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Pizza',
            'Burger',
            'Pasta',
        ] as $name) {
            Category::updateOrCreate(
                ['name' => $name],
                ['description' => null]
            );
        }
    }
}
