<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehadiranMesyuarat extends Model
{
    use HasFactory;

    protected $table = 'kehadiran_mesyuarats';

    protected $fillable = [
        'mesyuarat_id',
        'staff_id',
        'status_kehadiran',
        'catatan'
    ];

    public function mesyuarat()
    {
        return $this->belongsTo(Mesyuarat::class, 'mesyuarat_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}