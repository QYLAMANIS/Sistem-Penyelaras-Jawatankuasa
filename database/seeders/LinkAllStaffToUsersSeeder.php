<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LinkAllStaffToUsersSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('📋 Linking all staff to users...');
        
        $staffWithoutUser = DB::table('staff')->whereNull('user_id')->get();
        $linked = 0;
        $created = 0;
        
        foreach ($staffWithoutUser as $staff) {
            $user = DB::table('users')->where('email', $staff->email)->first();
            
            if ($user) {
                DB::table('staff')
                    ->where('id', $staff->id)
                    ->update([
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'updated_at' => now(),
                    ]);
                $linked++;
            } else {
                // Create user baru
                $userId = DB::table('users')->insertGetId([
                    'name' => $staff->nama_staff,
                    'email' => $staff->email,
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                DB::table('staff')
                    ->where('id', $staff->id)
                    ->update([
                        'user_id' => $userId,
                        'updated_at' => now(),
                    ]);
                $created++;
            }
        }
        
        $this->command->info("✅ Linked {$linked} staff to existing users.");
        $this->command->info("✅ Created {$created} new users.");
        $this->command->info('🎉 Done!');
    }
}