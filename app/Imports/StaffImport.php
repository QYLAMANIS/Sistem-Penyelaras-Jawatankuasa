<?php

namespace App\Imports;

use App\Models\Staff;
use App\Models\Department;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StaffImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {

    $departmentName = trim($row['department']);
    $department = Department::where('nama_department', $departmentName)->first();
    
    if (!$department) {
        throw new \Exception("Department '{$departmentName}' tidak ditemui");
    }
    
    // Handle staff_id
    $staffId = $row['staff_id'] ?? null;
    
    // If staff_id exists, check if already in database
    if (!empty($staffId)) {
        $existingStaff = Staff::where('staff_id', $staffId)->first();
        if ($existingStaff) {
            // Skip this row if staff_id already exists
            return null;
        }
    } else {
        // Auto-generate new staff_id
        $lastStaff = Staff::orderBy('id', 'desc')->first();
        $lastNum = $lastStaff ? intval(preg_replace('/[^0-9]/', '', $lastStaff->staff_id)) : 0;
        $staffId = 'STF' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    }
    
        // Trim department name to remove extra spaces
        $departmentName = trim($row['department']);  // ← TAMBAH trim() INI
        
        // Cari department berdasarkan nama
        $department = Department::where('nama_department', $departmentName)->first();
        
        if (!$department) {
            throw new \Exception("Department '{$departmentName}' tidak ditemui");
        }
        
        // Generate staff_id jika kosong
        $staffId = $row['staff_id'] ?? null;
        if (empty($staffId)) {
            $lastStaff = Staff::orderBy('id', 'desc')->first();
            $lastNum = $lastStaff ? intval(substr($lastStaff->staff_id, 3)) : 0;
            $staffId = 'STF' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        }
        
        // Generate email jika kosong
        $email = $row['email'] ?? null;
        if (empty($email) && !empty($row['nama'])) {
            $emailName = strtolower(str_replace(' ', '.', trim($row['nama'])));
            $email = $emailName . '@uthm.edu.my';
        }
        
        return new Staff([
            'staff_id' => $staffId,
            'no_staf' => $staffId,
            'nama_staff' => $row['nama'],
            'email' => $email,
            'no_telefon' => $row['no_telefon'] ?? null,
            'jawatan' => $row['jawatan'] ?? null,
            'department_id' => $department->id,
            'status' => $row['status'] ?? 'aktif',
        ]);
    }
}