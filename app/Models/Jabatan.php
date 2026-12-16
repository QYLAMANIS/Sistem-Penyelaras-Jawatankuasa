<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $table = 'jabatans';
    
    protected $fillable = [
        'fakulti_id',
        'nama_jabatan',
        'kod_jabatan',
        'ketua_jabatan',
        'email',
        'status'
    ];

    public function fakulti(): BelongsTo
    {
        return $this->belongsTo(Fakulti::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }
}