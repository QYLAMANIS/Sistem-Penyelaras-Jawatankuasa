<?php

namespace App\Imports;

use App\Models\Administration;
use App\Models\Jabatan;
use App\Models\Jawatankuasa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AdministrationsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Auto create jabatan kalau tak wujud
        $jabatan = Jabatan::firstOrCreate([
            'nama' => trim($row['jabatan'])
        ]);

        // Ambil jawatankuasa pertama dulu
        $jawatankuasa = Jawatankuasa::first();

        return new Administration([
            'nama' => $row['nama'] ?? null,
            'jawatan' => $row['jawatan'] ?? null,
            'jabatan_id' => $jabatan->id,
            'jawatankuasa_id' => $jawatankuasa?->id,
        ]);
    }
}