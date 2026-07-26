<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuCategory;
use Illuminate\Support\Str;

class MenuCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Coffee',
                'slug' => Str::slug('Coffee'),
                'description' => 'Various coffee beverages from espresso to cold brew',
                'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&h=300&fit=crop',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Non-Coffee',
                'slug' => Str::slug('Non-Coffee'),
                'description' => 'Refreshing non-coffee drinks like tea, chocolate, and smoothies',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=300&fit=crop',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Food',
                'slug' => Str::slug('Food'),
                'description' => 'Delicious food items to accompany your drinks',
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=300&fit=crop',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Dessert',
                'slug' => Str::slug('Dessert'),
                'description' => 'Sweet treats and desserts',
                'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400&h=300&fit=crop',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Snacks',
                'slug' => Str::slug('Snacks'),
                'description' => 'Light snacks and finger foods',
                'image' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?w=400&h=300&fit=crop',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            MenuCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
