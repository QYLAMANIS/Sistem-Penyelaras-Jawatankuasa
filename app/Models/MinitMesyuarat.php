<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MinitMesyuarat extends Model
{
    use HasFactory;

    protected $table = 'minit_mesyuarats';

    protected $fillable = [
        'mesyuarat_id',
        'perkara',
        'keputusan',
        'tindakan',
        'penanggungjawab',
        'tarikh_tamat',
        'status'
    ];

    protected $casts = [
        'tarikh_tamat' => 'date',
    ];

    public function mesyuarat()
    {
        return $this->belongsTo(Mesyuarat::class, 'mesyuarat_id');
    }

    public function penanggungjawabStaff()
    {
        return $this->belongsTo(Staff::class, 'penanggungjawab');
    }
}