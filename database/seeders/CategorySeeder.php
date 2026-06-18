<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Database seeding in Laravel is a powerful tool 
     * that allows developers to populate their databases 
     * with test data quickly and efficiently. This feature is invaluable for testing, development, and even initial production setups.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'John Doe',
            'dec' => 'johndoe@example.com',
        ]);
    }
}
