<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

protected $fillable = [
    'mesyuarat_id',
    'jenis_surat',
    'kandungan',
    'tarikh_jana',
    'nama_fail',
    'path',
    'created_by'
];

    protected $casts = [
        'include_agenda' => 'boolean',
        'include_attendance' => 'boolean',
        'include_minutes' => 'boolean'
    ];

    public function mesyuarat()
    {
        return $this->belongsTo(Mesyuarat::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getJenisSuratLabelAttribute()
    {
        $labels = [
            'panggilan' => 'Surat Panggilan Mesyuarat',
            'minit' => 'Minit Mesyuarat',
            'edaran' => 'Surat Edaran',
            'lain' => 'Lain-lain'
        ];
        return $labels[$this->jenis_surat] ?? $this->jenis_surat;
    }
}