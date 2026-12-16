<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\Jawatankuasa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignJawatankuasaToStaffSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('📋 Starting to assign jawatankuasa to all staff...');
        
        // 🔥 Dapatkan semua staff dari table staff
        $staffs = Staff::all();
        
        if ($staffs->isEmpty()) {
            $this->command->warn('⚠️ No staff found in staff table!');
            return;
        }
        
        $this->command->info("Found {$staffs->count()} staff members.");
        
        // 🔥 Dapatkan atau create jawatankuasa
        $jawatankuasa = Jawatankuasa::firstOrCreate(
            ['nama_jawatankuasa' => 'Jawatankuasa Akademik FSKTM'],
            ['tahun' => date('Y')]
        );
        
        $this->command->info("Using jawatankuasa: {$jawatankuasa->nama_jawatankuasa} (ID: {$jawatankuasa->id})");
        
        $assigned = 0;
        $skipped = 0;
        
        // 🔥 Assign kepada setiap staff
        foreach ($staffs as $staff) {
            // Check if already assigned
            $exists = DB::table('jawatankuasa_staff')
                ->where('staff_id', $staff->id)
                ->where('jawatankuasa_id', $jawatankuasa->id)
                ->exists();
            
            if ($exists) {
                $skipped++;
                continue;
            }
            
            // Assign jawatankuasa
            DB::table('jawatankuasa_staff')->insert([
                'staff_id' => $staff->id,
                'jawatankuasa_id' => $jawatankuasa->id,
                'peranan' => 'Ahli',
                'peranan_dalam_jk' => 'Ahli',
                'status' => 'aktif',
                'pemberat' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $assigned++;
        }
        
        $this->command->info("✅ Assigned to {$assigned} staff members.");
        $this->command->info("⏭️ Skipped {$skipped} staff (already assigned).");
        
        $this->command->info('🎉 Done!');
    }
}