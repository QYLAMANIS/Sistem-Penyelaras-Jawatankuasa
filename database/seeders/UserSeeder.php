<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin FSKTM',
            'email' => 'admin@fsktm.uthm.edu.my',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Penyelaras',
            'email' => 'penyelaras@fsktm.uthm.edu.my',
            'password' => Hash::make('password123'),
        ]);

        $this->command->info('Users created successfully!');
    }
}


