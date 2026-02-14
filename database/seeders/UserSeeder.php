<?php

namespace Database\Seeders;

use App\Enum\UsersTypesEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Manager
        User::create([
            'name' => 'Manager',
            'email' => 'manager@admin.com',
            'phone' => '01069867871',
            'type' => UsersTypesEnum::MANAGER,
            'password' => bcrypt('task_password'),
            'email_verified_at' => now(),
        ]);

        // User
        User::create([
            'name' => 'User',
            'email' => 'user@admin.com',
            'phone' => '01004054291',
            'type' => UsersTypesEnum::USER,
            'password' => bcrypt('task_password'),
            'email_verified_at' => now(),
        ]);
    }
}
