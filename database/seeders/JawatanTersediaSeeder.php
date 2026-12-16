<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JawatanTersediaSeeder extends Seeder
{
    public function run(): void
    {
        $jawatan = [
            // Pengurusan (Weight 5)
            ['nama_jawatan' => 'Pengerusi', 'kategori' => 'Pengurusan', 'pemberat_default' => 5],
            ['nama_jawatan' => 'Timbalan Pengerusi', 'kategori' => 'Pengurusan', 'pemberat_default' => 4],
            ['nama_jawatan' => 'Wakil Dekan', 'kategori' => 'Pengurusan', 'pemberat_default' => 5],
            ['nama_jawatan' => 'Ketua Jabatan', 'kategori' => 'Pengurusan', 'pemberat_default' => 4],
            
            // Akademik (Weight 3)
            ['nama_jawatan' => 'Penyelaras Program', 'kategori' => 'Akademik', 'pemberat_default' => 3],
            ['nama_jawatan' => 'Penyelaras Latihan Industri', 'kategori' => 'Akademik', 'pemberat_default' => 3],
            ['nama_jawatan' => 'Penyelaras Penyelidikan', 'kategori' => 'Akademik', 'pemberat_default' => 3],
            ['nama_jawatan' => 'Penyelaras Kursus', 'kategori' => 'Akademik', 'pemberat_default' => 2],
            ['nama_jawatan' => 'Penyelaras Kualiti', 'kategori' => 'Akademik', 'pemberat_default' => 2],
            ['nama_jawatan' => 'Ahli Jawatankuasa', 'kategori' => 'Akademik', 'pemberat_default' => 2],
            
            // Pentadbiran (Weight 1-2)
            ['nama_jawatan' => 'Setiausaha', 'kategori' => 'Pentadbiran', 'pemberat_default' => 2],
            ['nama_jawatan' => 'Urusetia', 'kategori' => 'Pentadbiran', 'pemberat_default' => 1],
            ['nama_jawatan' => 'Pegawai Aset Teknikal', 'kategori' => 'Teknikal', 'pemberat_default' => 1],
            
            // Lain-lain
            ['nama_jawatan' => 'Pengurus Makmal', 'kategori' => 'Teknikal', 'pemberat_default' => 2],
            ['nama_jawatan' => 'Felo', 'kategori' => 'Akademik', 'pemberat_default' => 2],
        ];

        DB::table('jawatan_tersedia')->insert($jawatan);
    }
}