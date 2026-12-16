<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    use HasFactory;

    protected $table = 'keahlian';

    protected $fillable = [
        'jawatankuasa_id',
        'staff_id',
        'peranan',
        'status',
        'tarikh_mula',
        'tarikh_tamat',
        'catatan'
    ];

    public function jawatankuasa()
    {
        return $this->belongsTo(Jawatankuasa::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}