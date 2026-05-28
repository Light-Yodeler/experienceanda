<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@example.com',
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles(['admin']);

        // Create a sample regular user
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Sample User',
                'email'    => 'user@example.com',
                'password' => Hash::make('password'),
            ]
        );
        $user->syncRoles(['user']);

        $this->command->info('Admin and sample user seeded.');
        $this->command->table(
            ['Email', 'Password', 'Role'],
            [
                ['admin@example.com', 'password', 'admin'],
                ['user@example.com',  'password', 'user'],
            ]
        );
    }
}
