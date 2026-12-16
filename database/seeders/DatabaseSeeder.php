<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
public function run()
{
    $this->call([
        UserSeeder::class,
        SesiSeeder::class,
       // JawatankuasaSeeder::class,
        JawatanSeeder::class, 
        StaffSeeder::class,
    ]);
}
}