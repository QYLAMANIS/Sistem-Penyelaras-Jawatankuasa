<?php

namespace App\Imports;

use App\Models\Staff;
use App\Models\Department;
use App\Models\Jawatankuasa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Log;

class StaffWithJawatankuasaImport implements ToModel, WithHeadingRow, WithValidation
{
    private $successCount = 0;
    private $skipCount = 0;
    
    public function model(array $row)
    {
        // Check if staff already exists
        $existingStaff = Staff::where('email', trim($row['email']))->first();
        
        if ($existingStaff) {
            $this->skipCount++;
            Log::warning("Skipped - Email already exists: " . $row['email']);
            return null;
        }
        
        // Find or create department
        $departmentName = trim($row['department']);
        $department = Department::where('nama_department', $departmentName)->first();
        
        if (!$department) {
            $department = Department::create([
                'kod_department' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $departmentName), 0, 10)),
                'nama_department' => $departmentName,
                'status' => 'aktif'
            ]);
        }
        
        // Handle date
        $tarikhMulaKerja = isset($row['tarikh_mula_kerja']) 
            ? date('Y-m-d', strtotime($row['tarikh_mula_kerja'])) 
            : now();
        
        // Create staff
        $staff = Staff::create([
            'staff_id' => trim($row['staff_id']),
            'nama' => trim($row['nama']),
            'email' => trim($row['email']),
            'no_telefon' => $row['no_telefon'] ?? null,
            'jawatan' => trim($row['jawatan']),
            'gelaran' => $row['gelaran'] ?? null,
            'department_id' => $department->id,
            'bidang_kepakaran' => $row['bidang_kepakaran'] ?? null,
            'status' => $row['status'] ?? 'aktif',
            'tarikh_mula_kerja' => $tarikhMulaKerja,
            'alamat' => $row['alamat'] ?? null,
        ]);
        
        // Assign jawatankuasa to staff
        $this->assignJawatankuasa($staff, $row);
        
        $this->successCount++;
        
        return $staff;
    }
    
    private function assignJawatankuasa(Staff $staff, array $row)
    {
        // Loop through all columns that start with 'jawatankuasa_'
        foreach ($row as $key => $value) {
            if (str_starts_with($key, 'jawatankuasa_') && !empty($value)) {
                $jkName = trim($value);
                
                // Find or create jawatankuasa
                $jawatankuasa = Jawatankuasa::where('nama_jawatankuasa', $jkName)->first();
                
                if (!$jawatankuasa) {
                    // Create new jawatankuasa if not exists
                    $jawatankuasa = Jawatankuasa::create([
                        'kod_jawatankuasa' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $jkName), 0, 15)),
                        'nama_jawatankuasa' => $jkName,
                        'kategori' => 'Umum',
                        'bidang' => 'Lain-lain',
                        'status' => 'aktif'
                    ]);
                    Log::info("Created new jawatankuasa: " . $jkName);
                }
                
                // Assign staff to jawatankuasa if not already assigned
                if (!$staff->jawatankuasas->contains($jawatankuasa->id)) {
                    $staff->jawatankuasas()->attach($jawatankuasa->id, [
                        'peranan_dalam_jk' => 'Ahli',
                        'tarikh_mula' => now(),
                        'status' => 'aktif'
                    ]);
                }
            }
        }
    }
    
    public function rules(): array
    {
        return [
            'staff_id' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'jawatan' => 'required',
            'department' => 'required',
        ];
    }
    
    public function customValidationMessages()
    {
        return [
            'staff_id.required' => 'Staff ID wajib diisi',
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'jawatan.required' => 'Jawatan wajib diisi',
            'department.required' => 'Department wajib diisi',
        ];
    }
    
    public function getSuccessCount()
    {
        return $this->successCount;
    }
    
    public function getSkipCount()
    {
        return $this->skipCount;
    }
}