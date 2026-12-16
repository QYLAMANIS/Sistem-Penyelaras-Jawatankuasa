<?php
// database/seeders/JawatankuasaListSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jawatankuasa;
use Illuminate\Support\Facades\DB;

class JawatankuasaListSeeder extends Seeder
{
    public function run()
    {
        // First, truncate the table (optional - if you want to replace all data)
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // Jawatankuasa::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $jawatankuasas = [
            // JK Pengurusan & Pentadbiran
            ['kod_jawatankuasa' => 'JK-PENG-01', 'nama_jawatankuasa' => 'JK Pengurusan Fakulti', 'group' => 'JK Pengurusan', 'kategori' => 'Pentadbiran', 'pemberat' => 3, 'status' => 'aktif', 'sort_order' => 1],
            ['kod_jawatankuasa' => 'JK-AKD-01', 'nama_jawatankuasa' => 'JK Akademik Fakulti', 'group' => 'JK Akademik', 'kategori' => 'Akademik', 'pemberat' => 3, 'status' => 'aktif', 'sort_order' => 2],
            
            // JK Siswazah
            ['kod_jawatankuasa' => 'JK-SIS-01', 'nama_jawatankuasa' => 'JK Peng. Siswazah Fakulti / JK Pemeriksa PG', 'group' => 'JK Siswazah', 'kategori' => 'Akademik', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 3],
            ['kod_jawatankuasa' => 'JK-UG-01', 'nama_jawatankuasa' => 'JK Pemeriksa Fakulti UG', 'group' => 'JK Pemeriksa', 'kategori' => 'Akademik', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 4],
            
            // JK Staf & Sumber Manusia
            ['kod_jawatankuasa' => 'JK-PIL-01', 'nama_jawatankuasa' => 'JK Pemilih Jawatan Staf Akademik', 'group' => 'JK Staf', 'kategori' => 'Sumber Manusia', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 5],
            ['kod_jawatankuasa' => 'JK-KES-01', 'nama_jawatankuasa' => 'JK Kesepakatan Fakulti', 'group' => 'JK Staf', 'kategori' => 'Sumber Manusia', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 6],
            ['kod_jawatankuasa' => 'JK-CUTI-01', 'nama_jawatankuasa' => 'JK Cuti Belajar Fakulti', 'group' => 'JK Staf', 'kategori' => 'Sumber Manusia', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 7],
            
            // JK Keselamatan & Aset
            ['kod_jawatankuasa' => 'JK-ASET-01', 'nama_jawatankuasa' => 'JK Pengurusan Aset Alih Fakulti', 'group' => 'JK Aset', 'kategori' => 'Pengurusan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 8],
            ['kod_jawatankuasa' => 'JK-KKP-01', 'nama_jawatankuasa' => 'JK Keselamatan dan Kesihatan Pekerjaan', 'group' => 'JK Keselamatan', 'kategori' => 'Keselamatan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 9],
            ['kod_jawatankuasa' => 'JK-ERT-01', 'nama_jawatankuasa' => 'Pasukan Bertindak Kecemasan (ERT)', 'group' => 'JK Keselamatan', 'kategori' => 'Keselamatan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 10],
            
            // JK Teknikal & Sebut Harga
            ['kod_jawatankuasa' => 'JK-TEK-01', 'nama_jawatankuasa' => 'JK Penilaian Teknikal Sebut Harga', 'group' => 'JK Teknikal', 'kategori' => 'Kewangan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 11],
            ['kod_jawatankuasa' => 'JK-RISIKO-01', 'nama_jawatankuasa' => 'JK Pengurusan Risiko Fakulti', 'group' => 'JK Risiko', 'kategori' => 'Pengurusan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 12],
            ['kod_jawatankuasa' => 'JK-TENAGA-01', 'nama_jawatankuasa' => 'JK Pengurusan dan Kecekapan Tenaga', 'group' => 'JK Tenaga', 'kategori' => 'Kelestarian', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 13],
            
            // JK HEPA & EKSA
            ['kod_jawatankuasa' => 'JK-HEPA-01', 'nama_jawatankuasa' => 'JK HEPA', 'group' => 'JK HEPA', 'kategori' => 'HEP', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 14],
            ['kod_jawatankuasa' => 'JK-EKSA-01', 'nama_jawatankuasa' => 'JK Ekosistem Kondusif & Sektor Awam (EKSA)', 'group' => 'JK EKSA', 'kategori' => 'Kualiti', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 15],
            
            // JK Kurikulum & Jadual
            ['kod_jawatankuasa' => 'JK-KUR-01', 'nama_jawatankuasa' => 'JK Kurikulum & Silibus (Pra Siswazah)', 'group' => 'JK Kurikulum', 'kategori' => 'Akademik', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 16],
            ['kod_jawatankuasa' => 'JK-KUR-SIS-01', 'nama_jawatankuasa' => 'JK Kurikulum & Silibus (Siswazah)', 'group' => 'JK Kurikulum', 'kategori' => 'Akademik', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 17],
            ['kod_jawatankuasa' => 'JK-JADUAL-01', 'nama_jawatankuasa' => 'JK Penyelarasan Jadual Waktu', 'group' => 'JK Jadual', 'kategori' => 'Akademik', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 18],
            
            // JK Pelajar & Mobiliti
            ['kod_jawatankuasa' => 'JK-MOBIL-01', 'nama_jawatankuasa' => 'JK Mobiliti Pelajar', 'group' => 'JK Pelajar', 'kategori' => 'HEP', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 19],
            ['kod_jawatankuasa' => 'JK-KUALITI-01', 'nama_jawatankuasa' => 'JK Kecil Kualiti (MS ISO 9001: 2015)', 'group' => 'JK Kualiti', 'kategori' => 'Kualiti', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 20],
            ['kod_jawatankuasa' => 'JK-OBE-01', 'nama_jawatankuasa' => 'JK Jaminan Kualiti Akademik, Akreditasi & Outcome Based Education (OBE)', 'group' => 'JK Kualiti', 'kategori' => 'Kualiti', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 21],
            
            // Academy & Pusat
            ['kod_jawatankuasa' => 'JK-CISCO-01', 'nama_jawatankuasa' => 'CISCO Academy', 'group' => 'Academy', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 22],
            ['kod_jawatankuasa' => 'JK-ARUBA-01', 'nama_jawatankuasa' => 'JK ARUBA Academy', 'group' => 'Academy', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 23],
            
            // JK Pembelajaran & Projek
            ['kod_jawatankuasa' => 'JK-ATAS-01', 'nama_jawatankuasa' => 'JK Pembelajaran Atas Talian', 'group' => 'JK Pembelajaran', 'kategori' => 'Akademik', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 24],
            ['kod_jawatankuasa' => 'JK-PROJEK-01', 'nama_jawatankuasa' => 'JK Projek Pelajar dan Kemahiran', 'group' => 'JK Projek', 'kategori' => 'HEP', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 25],
            ['kod_jawatankuasa' => 'JK-STEM-01', 'nama_jawatankuasa' => 'JKSULAM & Science, Technology, Engineering And Mathematics (STEM)', 'group' => 'JK STEM', 'kategori' => 'Akademik', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 26],
            
            // JK Industri & Hubungan
            ['kod_jawatankuasa' => 'JK-ARTIK-01', 'nama_jawatankuasa' => 'JK Artikulasi', 'group' => 'JK Industri', 'kategori' => 'Hubungan Industri', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 27],
            ['kod_jawatankuasa' => 'JK-LATIH-01', 'nama_jawatankuasa' => 'JK Latihan dan Hubungan Industri', 'group' => 'JK Industri', 'kategori' => 'Hubungan Industri', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 28],
            ['kod_jawatankuasa' => 'JK-HUBIN-01', 'nama_jawatankuasa' => 'JK Hubungan Industri, Masyarakat & Antarabangsa', 'group' => 'JK Industri', 'kategori' => 'Hubungan Industri', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 29],
            
            // JK Promosi & Media
            ['kod_jawatankuasa' => 'JK-PROMO-01', 'nama_jawatankuasa' => 'JK Promosi & Perhubungan Korporat', 'group' => 'JK Promosi', 'kategori' => 'Komunikasi', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 30],
            ['kod_jawatankuasa' => 'JK-MEDIA-01', 'nama_jawatankuasa' => 'JK Media', 'group' => 'JK Promosi', 'kategori' => 'Komunikasi', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 31],
            ['kod_jawatankuasa' => 'JK-TENDER-01', 'nama_jawatankuasa' => 'JK Penentuan Teknikal Sebut Harga & Tender', 'group' => 'JK Teknikal', 'kategori' => 'Kewangan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 32],
            
            // JK Inovasi & Penerbitan
            ['kod_jawatankuasa' => 'JK-INOVASI-01', 'nama_jawatankuasa' => 'JK Inovasi', 'group' => 'JK Inovasi', 'kategori' => 'Penyelidikan', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 33],
            ['kod_jawatankuasa' => 'JK-PENERBIT-01', 'nama_jawatankuasa' => 'JK Penerbitan', 'group' => 'JK Penerbitan', 'kategori' => 'Akademik', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 34],
            ['kod_jawatankuasa' => 'JK-KELAB-01', 'nama_jawatankuasa' => 'JK Kelab Pelajar (FSKTM PG Student Society)', 'group' => 'JK Pelajar', 'kategori' => 'HEP', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 35],
            
            // JK Audit & Pembangunan
            ['kod_jawatankuasa' => 'JK-PDTI-01', 'nama_jawatankuasa' => 'JK Audit Penilaian Premier Digital Tech Institution (PDTI)', 'group' => 'JK Audit', 'kategori' => 'Kualiti', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 36],
            ['kod_jawatankuasa' => 'JK-PROPEM-01', 'nama_jawatankuasa' => 'JK Pembangunan Mahasiswa (PROPEM)', 'group' => 'JK Pembangunan', 'kategori' => 'HEP', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 37],
            ['kod_jawatankuasa' => 'JK-PROPEG-01', 'nama_jawatankuasa' => 'JK Pembangunan Graduan (PROPEG)', 'group' => 'JK Pembangunan', 'kategori' => 'HEP', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 38],
            
            // JK Penyelidikan
            ['kod_jawatankuasa' => 'JK-PENYELIDIK-01', 'nama_jawatankuasa' => 'JK Penyelidikan & Inovasi', 'group' => 'JK Penyelidikan', 'kategori' => 'Penyelidikan', 'pemberat' => 2, 'status' => 'aktif', 'sort_order' => 39],
            
            // Research Centers
            ['kod_jawatankuasa' => 'JK-SMC-01', 'nama_jawatankuasa' => 'Soft Computing and Data Mining Center (SMC)', 'group' => 'Research Center', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 40],
            ['kod_jawatankuasa' => 'JK-CIAS-01', 'nama_jawatankuasa' => 'Center of Intelligent and Autonomous Systems (CIAS)', 'group' => 'Research Center', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 41],
            ['kod_jawatankuasa' => 'JK-CISR-01', 'nama_jawatankuasa' => 'Center of Information Security Research (CISR)', 'group' => 'Research Center', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 42],
            
            // Research Groups
            ['kod_jawatankuasa' => 'JK-AROMA-01', 'nama_jawatankuasa' => 'Applications & Research on Multimedia (ARoMa)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 43],
            ['kod_jawatankuasa' => 'JK-AIS-01', 'nama_jawatankuasa' => 'Applied Information System (AiS)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 44],
            ['kod_jawatankuasa' => 'JK-CIDA-01', 'nama_jawatankuasa' => 'Computational Intelligence & Data Analytics (CIDA)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 45],
            ['kod_jawatankuasa' => 'JK-WEST-01', 'nama_jawatankuasa' => 'Web Science and Technology (WeST)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 46],
            ['kod_jawatankuasa' => 'JK-MSP-01', 'nama_jawatankuasa' => 'Media and Signal Processing (MSP)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 47],
            ['kod_jawatankuasa' => 'JK-SERG-01', 'nama_jawatankuasa' => 'Software Engineering Research Group (SERG)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 48],
            ['kod_jawatankuasa' => 'JK-ISIG-01', 'nama_jawatankuasa' => 'Information Security Interest Group (ISIG)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 49],
            ['kod_jawatankuasa' => 'JK-SIG-01', 'nama_jawatankuasa' => 'Software Testing Group (SIG)', 'group' => 'Research Group', 'kategori' => 'Pusat', 'pemberat' => 1, 'status' => 'aktif', 'sort_order' => 50],
        ];
        
        foreach ($jawatankuasas as $jk) {
            // Check if exists, if not create
            Jawatankuasa::updateOrCreate(
                ['nama_jawatankuasa' => $jk['nama_jawatankuasa']],
                $jk
            );
        }
        
        $this->command->info('59 Jawatankuasa telah berjaya dimasukkan ke dalam database!');
    }
}