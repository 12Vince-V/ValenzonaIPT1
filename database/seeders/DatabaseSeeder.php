<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
            MemberSeeder::class,
            // Add LoanSeeder if you want to create sample loans
        ]);
    }
}