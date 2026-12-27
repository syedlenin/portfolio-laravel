<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@portfolio.com'],
            [
                'name'               => 'Admin User',
                'email'              => 'admin@portfolio.com',
                'password'           => Hash::make('password'),
                'email_verified_at'  => now(),
            ]
        );
        $admin->is_admin = true;
        $admin->save();

        $this->command->info('Admin user created: admin@portfolio.com / password');
    }
}
