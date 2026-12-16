<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jawatan;

class JawatanSeeder extends Seeder
{
    public function run(): void
    {
        $jawatan = [
            ['nama_jawatan' => 'Dekan', 'kod_jawatan' => 'DKN', 'default_pemberat' => 5],
            ['nama_jawatan' => 'Timbalan Dekan (Akademik & Antarabangsa)', 'kod_jawatan' => 'TD-AA', 'default_pemberat' => 4],
            ['nama_jawatan' => 'Timbalan Dekan (HEP)', 'kod_jawatan' => 'TD-HEP', 'default_pemberat' => 4],
            ['nama_jawatan' => 'Timbalan Dekan (Penyelidikan & Perkongsian)', 'kod_jawatan' => 'TD-PPP', 'default_pemberat' => 4],
            ['nama_jawatan' => 'Ketua Jabatan', 'kod_jawatan' => 'KJ', 'default_pemberat' => 3],
            ['nama_jawatan' => 'Ketua Program', 'kod_jawatan' => 'KP', 'default_pemberat' => 2],
            ['nama_jawatan' => 'Pensyarah Kanan', 'kod_jawatan' => 'PSK', 'default_pemberat' => 1],
            ['nama_jawatan' => 'Pensyarah', 'kod_jawatan' => 'PS', 'default_pemberat' => 1],
            ['nama_jawatan' => 'Pensyarah Muda', 'kod_jawatan' => 'PSM', 'default_pemberat' => 1],
            ['nama_jawatan' => 'Felo', 'kod_jawatan' => 'FLO', 'default_pemberat' => 1],
            ['nama_jawatan' => 'Pegawai Tadbir', 'kod_jawatan' => 'PT', 'default_pemberat' => 1],
            ['nama_jawatan' => 'Pembantu Tadbir', 'kod_jawatan' => 'PTB', 'default_pemberat' => 1],
        ];
        
        foreach ($jawatan as $j) {
            Jawatan::create($j);
        }
    }
}