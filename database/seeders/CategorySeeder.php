<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'description' => 'Fictional books'],
            ['name' => 'Non-Fiction', 'description' => 'Non-fictional books'],
            ['name' => 'Science', 'description' => 'Scientific books'],
            ['name' => 'Technology', 'description' => 'Technology related books'],
            ['name' => 'History', 'description' => 'Historical books'],
            ['name' => 'Biography', 'description' => 'Biographical books'],
            ['name' => 'Children', 'description' => 'Children\'s books'],
            ['name' => 'Reference', 'description' => 'Reference books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}