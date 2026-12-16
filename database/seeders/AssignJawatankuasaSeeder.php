<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jawatankuasa;
use Illuminate\Database\Seeder;

class AssignJawatankuasaSeeder extends Seeder
{
    public function run()
    {
        // Dapatkan semua staff (role = 'user')
        $staffs = User::where('role', 'user')->get();
        
        // Dapatkan jawatankuasa sedia ada atau create
        $jawatankuasa = Jawatankuasa::firstOrCreate(
            ['nama_jawatankuasa' => 'Jawatankuasa Akademik'],
            ['tahun' => date('Y')]
        );
        
        // Assign kepada semua staff
        foreach ($staffs as $staff) {
            // Check if already assigned
            if (!$staff->jawatankuasas()->where('jawatankuasa_id', $jawatankuasa->id)->exists()) {
                $staff->jawatankuasas()->attach($jawatankuasa->id, [
                    'peranan' => 'Ahli'
                ]);
            }
        }
        
        $this->command->info('Jawatankuasa assigned to all staff!');
    }
}