<?php

namespace App\Imports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DepartmentsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Department([
            'kod_jabatan'   => $row['kod_jabatan'],
            'nama_jabatan'  => $row['nama_jabatan'],
            'status'        => $row['status'] ?? 'aktif',
            'deskripsi'     => $row['deskripsi'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'kod_jabatan' => 'required|unique:departments,kod_jabatan',
            'nama_jabatan' => 'required|unique:departments,nama_jabatan',
        ];
    }
}