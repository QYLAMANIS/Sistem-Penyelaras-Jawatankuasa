<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisJawatanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Kategori Jawatankuasa
            ['nama_peranan' => 'Pengerusi', 'kategori' => 'Jawatankuasa', 'default_pemberat' => 3],
            ['nama_peranan' => 'Timbalan Pengerusi', 'kategori' => 'Jawatankuasa', 'default_pemberat' => 2],
            ['nama_peranan' => 'Setiausaha', 'kategori' => 'Jawatankuasa', 'default_pemberat' => 2],
            ['nama_peranan' => 'AJK', 'kategori' => 'Jawatankuasa', 'default_pemberat' => 1],
            
            // Kategori Akademik
            ['nama_peranan' => 'Penyelaras Program', 'kategori' => 'Akademik', 'default_pemberat' => 2],
            ['nama_peranan' => 'Penyelia Projek', 'kategori' => 'Akademik', 'default_pemberat' => 1],
            ['nama_peranan' => 'Penasihat Pelajar', 'kategori' => 'Akademik', 'default_pemberat' => 1],
        ];
        DB::table('jenis_jawatans')->insert($data);
    }
}