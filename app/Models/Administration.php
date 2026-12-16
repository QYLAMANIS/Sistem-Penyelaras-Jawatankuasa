<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Jabatan;
use App\Models\Jawatankuasa;

class Administration extends Model
{
    protected $table = 'administrations'; // Tambah ni untuk jelas
    
    protected $fillable = ['nama', 'jawatan', 'jabatan_id', 'jawatankuasa_id'];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function jawatankuasa()
    {
        return $this->belongsTo(Jawatankuasa::class);
    }

    public function model(array $row)
    {
        // Cari jabatan, jika tak jumpa return null
        $jabatan = Jabatan::where('nama', $row['jabatan'] ?? '')->first();

        return new self([
            'nama' => $row['nama'] ?? null,
            'jawatan' => $row['jawatan'] ?? null,
            'jabatan_id' => $jabatan?->id ?? null, // PHP 8 nullsafe operator
        ]);
    }
}