<?php

namespace App\Imports;

use App\Models\Staff;
use App\Models\Department;
use App\Models\Jawatankuasa;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class StaffJawatankuasaRingkasImport implements ToCollection, WithHeadingRow
{
    private $successCount = 0;
    private $skipCount = 0;
    private $errors = [];
    
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                // Skip if no staff_id
                $staffId = trim($row['no_staf'] ?? $row['no_staf'] ?? '');
                if (empty($staffId)) {
                    $this->skipCount++;
                    $this->errors[] = "Baris " . ($row['row_num'] ?? '?') . ": No. Staf kosong";
                    continue;
                }
                
                $nama = trim($row['nama'] ?? '');
                if (empty($nama)) {
                    $this->skipCount++;
                    $this->errors[] = "Staff ID {$staffId}: Nama kosong";
                    continue;
                }
                
                // Check if staff already exists
                $existingStaff = Staff::where('staff_id', $staffId)->first();
                
                if ($existingStaff) {
                    $this->skipCount++;
                    $this->errors[] = "Staff ID {$staffId}: Sudah wujud dalam sistem (skip)";
                    continue;
                }
                
                // Check email already exists (auto generate email if needed)
                $autoEmail = strtolower(preg_replace('/[^a-zA-Z0-9]/', '.', $nama)) . '@uthm.edu.my';
                $emailExists = Staff::where('email', $autoEmail)->exists();
                if ($emailExists) {
                    $autoEmail = strtolower(preg_replace('/[^a-zA-Z0-9]/', '.', $nama)) . rand(1, 999) . '@uthm.edu.my';
                }
                
                // Find department by name
                $departmentName = trim($row['jabatan'] ?? '');
                $department = null;
                
                if (!empty($departmentName)) {
                    $department = Department::whereRaw('LOWER(nama_department) = ?', [strtolower($departmentName)])
                        ->orWhereRaw('LOWER(kod_department) = ?', [strtolower($departmentName)])
                        ->first();
                    
                    // Create department if not exists
                    if (!$department) {
                        $department = Department::create([
                            'kod_department' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $departmentName), 0, 10)),
                            'nama_department' => $departmentName,
                            'status' => 'aktif'
                        ]);
                    }
                } else {
                    // Default department if none provided
                    $department = Department::first();
                }
                
                // Get jawatan
                $jawatan = trim($row['jawatan'] ?? 'Staf');
                
                // Create new staff
                $staff = Staff::create([
                    'staff_id' => $staffId,
                    'nama' => $nama,
                    'email' => $autoEmail,
                    'no_telefon' => $row['no_telefon'] ?? null,
                    'jawatan' => $jawatan,
                    'gelaran' => $row['gelaran'] ?? null,
                    'department_id' => $department->id,
                    'bidang_kepakaran' => $row['bidang_kepakaran'] ?? null,
                    'status' => 'aktif',
                    'tarikh_mula_kerja' => now(),
                    'alamat' => $row['alamat'] ?? null,
                ]);
                
                $this->successCount++;
                
                // Assign jawatankuasa (multiple separated by comma)
                $jawatankuasaStr = trim($row['jawatankuasa'] ?? '');
                if (!empty($jawatankuasaStr)) {
                    $jawatankuasaNames = explode(',', $jawatankuasaStr);
                    
                    foreach ($jawatankuasaNames as $jkName) {
                        $jkName = trim($jkName);
                        if (empty($jkName)) continue;
                        
                        // Find jawatankuasa by name
                        $jawatankuasa = Jawatankuasa::where('nama_jawatankuasa', 'LIKE', "%{$jkName}%")->first();
                        
                        if ($jawatankuasa && !$staff->jawatankuasas->contains($jawatankuasa->id)) {
                            $staff->jawatankuasas()->attach($jawatankuasa->id, [
                                'peranan_dalam_jk' => 'Ahli',
                                'tarikh_mula' => now(),
                                'status' => 'aktif'
                            ]);
                        } elseif (!$jawatankuasa) {
                            $this->errors[] = "Staff {$staffId}: Jawatankuasa '{$jkName}' tidak ditemui";
                        }
                    }
                }
                
            } catch (\Exception $e) {
                $this->skipCount++;
                $this->errors[] = "Ralat: " . $e->getMessage();
                Log::error('Import ringkas error: ' . $e->getMessage());
            }
        }
    }
    
    public function getSuccessCount()
    {
        return $this->successCount;
    }
    
    public function getSkipCount()
    {
        return $this->skipCount;
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
}