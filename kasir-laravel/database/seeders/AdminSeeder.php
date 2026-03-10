<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin (langsung active)
        Admin::create([
            'email' => 'superadmin@kasir.com',
            'username' => 'Super Admin',
            'password' => Hash::make('admin123'),
            'level' => 'super_admin',
            'status' => 'active'
        ]);
    }
}
