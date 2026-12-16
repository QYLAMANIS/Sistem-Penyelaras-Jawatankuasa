<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakulti extends Model
{
    protected $table = 'fakultis';
    
    protected $fillable = [
        'kod_fakulti',
        'nama_fakulti',
        'dekan',
        'tahun_penubuhan',
        'jumlah_pelajar',
        'jumlah_staff_akademik',
        'jumlah_program',
        'visi',
        'misi',
        'program_sarjana_muda',
        'program_siswazah',
        'program_diploma',
        'email',
        'telefon',
        'website',
        'alamat',
        'status',
        'organisasi_struktur'
    ];
    
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}