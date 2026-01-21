<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Library Administrator',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin created: admin@library.com / password');

        // Create Member Users
        $memberData = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '555-0101',
                'address' => '123 Main Street, City, State 12345',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '555-0102',
                'address' => '456 Oak Avenue, City, State 12345',
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert@example.com',
                'phone' => '555-0103',
                'address' => '789 Pine Road, City, State 12345',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily@example.com',
                'phone' => '555-0104',
                'address' => '321 Elm Street, City, State 12345',
            ],
            [
                'name' => 'Michael Wilson',
                'email' => 'michael@example.com',
                'phone' => '555-0105',
                'address' => '654 Maple Drive, City, State 12345',
            ],
        ];

        foreach ($memberData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'member',
                'email_verified_at' => now(),
            ]);

            Member::create([
                'user_id' => $user->id,
                'member_id' => 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT),
                'phone' => $data['phone'],
                'address' => $data['address'],
                'membership_date' => now()->subMonths(rand(1, 12)),
                'status' => 'active',
            ]);

            $this->command->info("Member created: {$data['email']} / password");
        }
    }
}
