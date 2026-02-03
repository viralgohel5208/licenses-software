<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MasterAdminSeeder extends Seeder {

    public function run(): void
    {
        // Creating Master Admin User
        $superAdmin = User::create([
            'name' => 'Master Admin', 
            'email' => 'master-admin@gmail.com',
            'password' => Hash::make('123456789')
        ]);
        $superAdmin->assignRole('Master Admin');
    }
}
