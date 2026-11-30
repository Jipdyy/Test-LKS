<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wonogirimart.test'],
            [
                'name' => 'Administrator',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ] 
        );

        User::updateOrCreate(
            ['email' => 'staff@wonogirimart.test'],
            [
                'name' => 'Staff Mart',
                'password' => 'password123',
                'role' => 'staff',
                'is_active' => true,
            ] 
        );

        User::updateOrCreate(
            ['email' => 'nonaktif@wonogirimart.test'],
            [
                'name' => 'Tes 1',
                'password' => 'password123',
                'role' => 'staff',
                'is_active' => false,
            ] 
        );
    }
}
