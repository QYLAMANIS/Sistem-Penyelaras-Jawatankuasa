<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawatankuasaStaff extends Model
{
    protected $table = 'jawatankuasa_staff';

    protected $fillable = [
        'jawatankuasa_id',
        'staff_id',
        'peranan_dalam_jk',
        'pemberat',
        'tarikh_mula',
        'tarikh_tamat',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tarikh_mula' => 'date',
        'tarikh_tamat' => 'date',
    ];

    public function jawatankuasa()
    {
        return $this->belongsTo(Jawatankuasa::class, 'jawatankuasa_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}