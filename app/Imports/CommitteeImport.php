<?php

namespace App\Imports;

use App\Models\Committee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CommitteeImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Committee([
            'kod_jawatankuasa' => $row['kod'],
            'nama_jawatankuasa' => $row['nama'],
            'kategori' => $row['kategori'],
            'bidang' => $row['bidang'],
            'pemberat' => $row['pemberat'] ?? 0,
            'pengerusi' => $row['pengerusi'],
            'setiausaha' => $row['setiausaha'],
            'status' => $row['status'] ?? 'aktif'
        ]);
    }
}