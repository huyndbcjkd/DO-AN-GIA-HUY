<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bookstore.vn',
            'password' => Hash::make('123456'),
            'phone' => '0912345678',
            'address' => '123 Đường ABC',
            'city' => 'Hà Nội',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Customer users
        User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'customer1@bookstore.vn',
            'password' => Hash::make('123456'),
            'phone' => '0912345679',
            'address' => '456 Đường XYZ',
            'city' => 'Hà Nội',
            'role' => 'customer',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Trần Thị B',
            'email' => 'customer2@bookstore.vn',
            'password' => Hash::make('123456'),
            'phone' => '0987654321',
            'address' => '789 Đường 123',
            'city' => 'TP Hồ Chí Minh',
            'role' => 'customer',
            'is_active' => true,
        ]);
    }
}
