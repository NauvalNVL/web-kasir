<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $cashierRole = Role::where('slug', 'cashier')->first();

        // Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@nvcoffee.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create Cashier User
        User::firstOrCreate(
            ['email' => 'cashier@nvcoffee.com'],
            [
                'name' => 'Cashier User',
                'password' => bcrypt('password'),
                'role_id' => $cashierRole->id,
            ]
        );

        // Create additional Cashier Users
        for ($i = 1; $i <= 3; $i++) {
            User::firstOrCreate(
                ['email' => "cashier{$i}@nvcoffee.com"],
                [
                    'name' => "Cashier {$i}",
                    'password' => bcrypt('password'),
                    'role_id' => $cashierRole->id,
                ]
            );
        }
    }
}
