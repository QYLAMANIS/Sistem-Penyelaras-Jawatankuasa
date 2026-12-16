<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jawatan extends Model
{
    protected $table = 'jawatan';  // adjust table name if different
    
    protected $fillable = [
        'nama_jawatan',
        'kod_jawatan',
        'bebenan_kerja',
        'deskripsi',
        'kategori',
        'status',
        'default_pemberat'
    ];

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }
}