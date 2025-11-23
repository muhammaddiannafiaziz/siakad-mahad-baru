<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'Adminmahad'], // Cek apakah username 'admin' sudah ada?
            [
                'name' => 'Admin Mahad',
                'email' => 'mahad.aljamiah@uinsaid.ac.id',
                'password' => Hash::make('admin@mahad2025'), // Ganti password aman di sini
                'role_type' => 'admin',
                'is_active' => true,
            ]
        );
    }
}