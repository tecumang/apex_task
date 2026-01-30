<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $adminRole = Role::where('role_name', 'admin')->first();

        if (!$adminRole) {
            $adminRole = Role::create(['role_name' => 'admin']);
        }

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin@123'), // use a secure password in production
            'role_id' => $adminRole->id,
        ]);
    }
}
