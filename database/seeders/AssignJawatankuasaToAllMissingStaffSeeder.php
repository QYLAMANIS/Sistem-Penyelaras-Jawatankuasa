<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssignJawatankuasaToAllMissingStaffSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('📋 Assigning jawatankuasa to all staff without JK...');
        
        $staffWithoutJK = DB::table('staff')
            ->whereNotIn('id', function($query) {
                $query->select('staff_id')->from('jawatankuasa_staff');
            })
            ->get();
        
        $count = $staffWithoutJK->count();
        
        if ($count === 0) {
            $this->command->info('✅ All staff already have jawatankuasa!');
            return;
        }
        
        $this->command->info("Found {$count} staff without jawatankuasa.");
        
        $defaultJK = DB::table('jawatankuasas')->first();
        
        if (!$defaultJK) {
            $this->command->error('❌ No jawatankuasa found!');
            return;
        }
        
        $assigned = 0;
        
        foreach ($staffWithoutJK as $staff) {
            DB::table('jawatankuasa_staff')->insert([
                'staff_id' => $staff->id,
                'jawatankuasa_id' => $defaultJK->id,
                'peranan' => 'ahli',
                'peranan_dalam_jk' => 'Ahli Jawatankuasa',
                'status' => 'aktif',
                'pemberat' => 1,
                'tarikh_mula' => '2025-01-01',
                'tarikh_tamat' => '2026-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $assigned++;
        }
        
        $this->command->info("✅ Assigned to {$assigned} staff members.");
        $this->command->info('🎉 Done!');
    }
}