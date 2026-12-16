<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sesi;

class SesiSeeder extends Seeder
{
    public function run(): void
    {
        // Add sample sessions
        $sesi = [
            ['nama_sesi' => 'Sesi 2024/2025', 'tahun' => '2024', 'semester' => 1],
            ['nama_sesi' => 'Sesi 2024/2025', 'tahun' => '2024', 'semester' => 2],
        ];
        
        foreach ($sesi as $s) {
            Sesi::create($s);
        }
    }
}