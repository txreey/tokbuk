<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'name' => 'aduy',
            'email' => 'Owner@gmail.com',
            'password' => bcrypt('Owner666'),
            'role' => 'owner',
        ]);
        User::create([
            'name' => 'Putra Aarian',
            'email' => 'Kasir@gmail.com',
            'password' => bcrypt('Kasir666'),
            'role' => 'kasir',
        ]);
        User::create([
            'name' => 'Tri Aduy Arian',
            'email' => 'Admin@gmail.com',
            'password' => bcrypt('Admin666'),
            'role' => 'admin',
        ]);

        $this->call(BukuSeeder::class);
    }
}
