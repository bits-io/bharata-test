<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\User::updateOrCreate([
            'name' => 'Test User',
            'username' => 'test@example.com',
            'email' => 'test@example.com',
            'role' => RoleEnum::Admin->value
        ], [
            'password' => Hash::make('p@ssw0rd')
        ]);
    }
}
