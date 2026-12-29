<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(['name' => 'Marija Petrović', 'email' => 'zaposleni@test.com', 'password' => 'password', 'role' => 'employee']);
        User::create(['name' => 'Stefan Jovanović', 'email' => 'tehnicar@test.com', 'password' => 'password', 'role' => 'technician']);
        User::create(['name' => 'Jelena Marković', 'email' => 'admin@test.com', 'password' => 'password', 'role' => 'admin']);
    }
}
