<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $categories = MenuCategory::all();

        $coffeeMenuNames = [
            'Espresso', 'Americano', 'Cappuccino', 'Latte', 'Macchiato',
            'Mocha', 'Flat White', 'Affogato', 'Irish Coffee', 'Vietnamese Coffee',
            'Cold Brew', 'Iced Latte', 'Iced Americano', 'Frappuccino', 'Caramel Macchiato'
        ];

        $nonCoffeeMenuNames = [
            'Green Tea Latte', 'Matcha Latte', 'Chocolate Milk', 'Hot Chocolate',
            'Strawberry Smoothie', 'Mango Smoothie', 'Orange Juice', 'Lemonade',
            'Thai Tea', 'Milk Tea', 'Fruit Tea', 'Yogurt Drink'
        ];

        $foodMenuNames = [
            'Croissant', 'Bagel', 'Sandwich', 'Panini', 'Toast',
            'Muffin', 'Baguette', 'Burger', 'Pasta', 'Rice Bowl'
        ];

        $dessertMenuNames = [
            'Cheesecake', 'Brownie', 'Cookie', 'Cake Slice', 'Ice Cream',
            'Pudding', 'Tiramisu', 'Cannoli', 'Donut', 'Waffle'
        ];

        $snackMenuNames = [
            'French Fries', 'Onion Rings', 'Nachos', 'Popcorn', 'Chips',
            'Pretzel', 'Chicken Wings', 'Spring Roll', 'Samosa', 'Empanada'
        ];

        $allMenuNames = array_merge(
            $coffeeMenuNames,
            $nonCoffeeMenuNames,
            $foodMenuNames,
            $dessertMenuNames,
            $snackMenuNames
        );

        $images = [
            'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400&h=300&fit=crop',
            'https://images.unsplash.com/photo-1507133750040-4a8f57021571?w=400&h=300&fit=crop',
            'https://images.unsplash.com/photo-1512568400610-62da28bc8a13?w=400&h=300&fit=crop',
            'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=300&fit=crop',
            'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop',
        ];

        foreach ($allMenuNames as $index => $menuName) {
            $category = $categories[$index % $categories->count()];
            
            Menu::create([
                'menu_category_id' => $category->id,
                'name' => $menuName,
                'slug' => Str::slug($menuName) . '-' . rand(1, 999),
                'description' => $faker->sentence(10),
                'image' => $images[$index % count($images)],
                'price' => $faker->randomFloat(2, 15000, 85000),
                'cost' => $faker->randomFloat(2, 5000, 40000),
                'is_active' => true,
                'is_available' => $faker->boolean(90),
                'sort_order' => $index + 1,
                'stock' => $faker->numberBetween(0, 100),
                'low_stock_threshold' => 10,
            ]);
        }
    }
}
