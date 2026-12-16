<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        // Add sample staff
        $staff = [
            [
                'nama_staff' => 'Prof. Dr. Ahmad',
                'staff_id' => 'DKN001',
                'jawatan_id' => 1, // Dekan
                'email' => 'ahmad@uthm.edu.my',
                'status' => 'aktif',
            ],
            [
                'nama_staff' => 'Dr. Fatimah',
                'staff_id' => 'TD001',
                'jawatan_id' => 2, // Timbalan Dekan
                'email' => 'fatimah@uthm.edu.my',
                'status' => 'aktif',
            ],
        ];
        
        foreach ($staff as $s) {
            Staff::create($s);
        }
    }
}