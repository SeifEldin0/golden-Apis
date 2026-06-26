<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category' => 'Pizza',
                'name' => 'Margherita Pizza',
                'description' => 'Classic pizza with tomato sauce, mozzarella, and basil.',
                'ingredients' => 'Tomato sauce, mozzarella, basil, olive oil',
                'discount' => 0,
                'prices' => [
                    ['size' => 'Medium', 'price' => 180],
                    ['size' => 'Large', 'price' => 240],
                ],
            ],
            [
                'category' => 'Pizza',
                'name' => 'Pepperoni Pizza',
                'description' => 'Crispy pepperoni pizza with melted mozzarella.',
                'ingredients' => 'Tomato sauce, mozzarella, pepperoni',
                'discount' => 5,
                'prices' => [
                    ['size' => 'Medium', 'price' => 220],
                    ['size' => 'Large', 'price' => 290],
                ],
            ],
            [
                'category' => 'Burger',
                'name' => 'Golden Burger',
                'description' => 'Beef burger with cheddar, lettuce, tomato, and special sauce.',
                'ingredients' => 'Beef patty, cheddar, lettuce, tomato, sauce',
                'discount' => 10,
                'prices' => [
                    ['size' => 'Single', 'price' => 150],
                    ['size' => 'Double', 'price' => 210],
                ],
            ],
            [
                'category' => 'Burger',
                'name' => 'Chicken Burger',
                'description' => 'Grilled chicken burger with fresh vegetables and mayo.',
                'ingredients' => 'Chicken breast, lettuce, tomato, mayo',
                'discount' => 0,
                'prices' => [
                    ['size' => 'Regular', 'price' => 135],
                    ['size' => 'Combo', 'price' => 190],
                ],
            ],
            [
                'category' => 'Pasta',
                'name' => 'Alfredo Pasta',
                'description' => 'Creamy alfredo pasta with parmesan and grilled chicken.',
                'ingredients' => 'Pasta, cream, parmesan, chicken',
                'discount' => 0,
                'prices' => [
                    ['size' => 'Regular', 'price' => 170],
                    ['size' => 'Family', 'price' => 320],
                ],
            ],
            [
                'category' => 'Pasta',
                'name' => 'Arrabbiata Pasta',
                'description' => 'Spicy tomato pasta with garlic and chili.',
                'ingredients' => 'Pasta, tomato sauce, garlic, chili',
                'discount' => 0,
                'prices' => [
                    ['size' => 'Regular', 'price' => 145],
                    ['size' => 'Family', 'price' => 270],
                ],
            ],
        ];

        foreach ($products as $item) {
            $category = Category::firstOrCreate([
                'name' => $item['category'],
            ]);

            $product = Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'description' => $item['description'],
                    'ingredients' => $item['ingredients'],
                    'discount' => $item['discount'],
                    'is_active' => true,
                ]
            );

            $product->prices()->delete();

            foreach ($item['prices'] as $price) {
                $product->prices()->create($price);
            }
        }
    }
}
