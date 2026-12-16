<?php

namespace App\Imports;

use App\Models\Jawatankuasa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;

class JawatankuasaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        Log::info('Importing row: ' . json_encode($row));
        
        // Check if already exists
        $exists = Jawatankuasa::where('kod_jawatankuasa', $row['kod_jawatankuasa'])
            ->orWhere('nama_jawatankuasa', $row['nama_jawatankuasa'])
            ->exists();
        
        if ($exists) {
            Log::warning('Skipping duplicate: ' . $row['kod_jawatankuasa']);
            return null;
        }
        
        // Only use columns that exist in database
        return new Jawatankuasa([
            'kod_jawatankuasa' => $row['kod_jawatankuasa'],
            'nama_jawatankuasa' => $row['nama_jawatankuasa'],
            'group' => $row['group'] ?? 'Fakulti',
            'kategori' => $row['kategori'] ?? 'Tetap',
            'peranan' => $row['peranan'] ?? null,
            'objektif' => $row['objektif'] ?? null,
        ]);
    }
}