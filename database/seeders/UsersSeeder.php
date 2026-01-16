<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            "name" => "admin",
            "email" => "admin@gmail.com",
            "password" => Hash::make("123123123"),
            'is_admin' => true
        ]);

        $user = User::create([
            "name" => "bayan",
            "email" => "bayan@gmail.com",
            "password" => Hash::make("123123123"),
            "is_admin" => false
        ]);

        $user = User::create([
            "name" => "mohammad",
            "email" => "mohammad@gmail.com",
            "password" => Hash::make("mohammad123"),
            "is_admin" => false
        ]);
    }
}
