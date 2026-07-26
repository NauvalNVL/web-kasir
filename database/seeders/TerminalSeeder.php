<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Features\Terminal\Models\Terminal;

class TerminalSeeder extends Seeder
{
    public function run(): void
    {
        $terminals = [
            ['name' => 'Kasir 1', 'slug' => 'kasir-1', 'status' => 'active'],
            ['name' => 'Kasir 2', 'slug' => 'kasir-2', 'status' => 'active'],
            ['name' => 'Take Away', 'slug' => 'take-away', 'status' => 'active'],
        ];

        foreach ($terminals as $terminal) {
            Terminal::updateOrCreate(['slug' => $terminal['slug']], $terminal);
        }
    }
}
