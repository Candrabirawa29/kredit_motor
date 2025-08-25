<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(MotorSeeder::class);
        User::create([
            'name' => 'Test User',
            'email' => 'damar@gmail.com',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name' => 'Candra',
            'email' => 'candra@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
