<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawatanTersedia extends Model
{
    protected $table = 'jawatan_tersedia';
    
    protected $fillable = [
        'nama_jawatan',
        'kategori',
        'pemberat_default'
    ];
}