<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@simandis.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Akun Petugas
        User::create([
            'name' => 'Petugas TU',
            'email' => 'petugas@simandis.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        // Akun Pimpinan
        User::create([
            'name' => 'Pak Kaprodi',
            'email' => 'pimpinan@simandis.com',
            'password' => bcrypt('password'),
            'role' => 'pimpinan',
        ]);
    }
}
