<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisJawatan extends Model
{
    use HasFactory;

    protected $table = 'jenis_jawatans';

    protected $fillable = [
        'nama_peranan',
        'kategori',
        'default_pemberat',
        'status'
    ];

    // Many-to-Many dengan Jawatankuasa
    public function jawatankuasas()
    {
        return $this->belongsToMany(
            Jawatankuasa::class,
            'jawatankuasa_peranan',
            'jenis_jawatan_id',
            'jawatankuasa_id'
        )->withTimestamps();
    }

    // Scope untuk kategori Jawatankuasa
    public function scopeJawatankuasa($query)
    {
        return $query->where('kategori', 'Jawatankuasa');
    }

    // Scope untuk aktif sahaja
    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }
}