<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@email.com',
                'phone' => '555-0101',
                'address' => '123 Main St, Anytown, AN 12345',
                'status' => 'active',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@email.com',
                'phone' => '555-0102',
                'address' => '456 Oak Ave, Somewhere, SW 67890',
                'status' => 'active',
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@email.com',
                'phone' => '555-0103',
                'address' => '789 Pine Rd, Elsewhere, EW 13579',
                'status' => 'active',
            ],
            [
                'name' => 'Alice Williams',
                'email' => 'alice.williams@email.com',
                'phone' => '555-0104',
                'address' => '321 Elm Blvd, Nowhere, NW 24680',
                'status' => 'inactive',
            ],
            [
                'name' => 'Charlie Brown',
                'email' => 'charlie.brown@email.com',
                'phone' => '555-0105',
                'address' => '654 Maple Dr, Anywhere, AW 11223',
                'status' => 'active',
            ],
        ];

        foreach ($members as $memberData) {
            $memberData['member_id'] = 'MEM-' . strtoupper(Str::random(6));
            $memberData['membership_date'] = now()->subDays(rand(1, 365));
            
            Member::create($memberData);
        }
    }
}