<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuOption;

class MenuOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = Menu::all();

        $toppings = [
            [
                'name' => 'Extra Shot',
                'type' => 'add_on',
                'price' => 5000,
                'is_required' => false,
            ],
            [
                'name' => 'Boba',
                'type' => 'add_on',
                'price' => 8000,
                'is_required' => false,
            ],
            [
                'name' => 'Whipped Cream',
                'type' => 'add_on',
                'price' => 3000,
                'is_required' => false,
            ],
            [
                'name' => 'Cheese',
                'type' => 'add_on',
                'price' => 5000,
                'is_required' => false,
            ],
            [
                'name' => 'Large Size',
                'type' => 'size',
                'price' => 5000,
                'is_required' => false,
            ],
            [
                'name' => 'Less Sugar',
                'type' => 'customization',
                'price' => 0,
                'is_required' => false,
            ],
            [
                'name' => 'Extra Ice',
                'type' => 'customization',
                'price' => 0,
                'is_required' => false,
            ],
            [
                'name' => 'Oat Milk',
                'type' => 'customization',
                'price' => 5000,
                'is_required' => false,
            ],
            [
                'name' => 'Chocolate Syrup',
                'type' => 'add_on',
                'price' => 3000,
                'is_required' => false,
            ],
            [
                'name' => 'Caramel Drizzle',
                'type' => 'add_on',
                'price' => 3000,
                'is_required' => false,
            ],
        ];

        foreach ($menus as $menu) {
            // Assign 3-6 random toppings to each menu
            $randomToppings = collect($toppings)->shuffle()->take(rand(3, 6))->values();

            foreach ($randomToppings as $index => $topping) {
                MenuOption::create([
                    'menu_id' => $menu->id,
                    'name' => $topping['name'],
                    'type' => $topping['type'],
                    'price' => $topping['price'],
                    'is_required' => $topping['is_required'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
