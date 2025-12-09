<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        
        $adminEmail = 'khoureychyndiaye2022@gnail.com';
        $adminUser = User::where('email', $adminEmail)->first();

        if (!$adminUser) {
          
            User::create([
                'name' => 'Admin User',
                'email' => $adminEmail,
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]);
        }

       
        $userEmail = 'user@example.com';
        $normalUser = User::where('email', $userEmail)->first();

        if (!$normalUser) {
            User::create([
                'name' => 'Regular User',
                'email' => $userEmail,
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
            ]);
        }
    }
}
