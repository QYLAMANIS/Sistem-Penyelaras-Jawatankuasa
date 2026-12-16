<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peranan extends Model
{
    protected $table = 'peranan';  // ← UBAH: dari 'peranans' ke 'peranan'
    
    protected $fillable = [
        'nama_peranan',
        'kategori',
        'sort_order',
        'is_active',
        'default_pemberat',
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
}