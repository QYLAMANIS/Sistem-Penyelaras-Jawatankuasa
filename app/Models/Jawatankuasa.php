<?php
// app/Models/Jawatankuasa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jawatankuasa extends Model
{
    use HasFactory;
    
    protected $table = 'jawatankuasas';
    
    protected $fillable = [
        'kod_jawatankuasa',
        'nama_jawatankuasa',
        'group',
        'peringkat_jawatankuasa',
        'pemberat_jawatankuasa',
        'status',
        'bidang_tugas'
    ];
    
    protected $casts = [
        'pemberat_jawatankuasa' => 'integer',
    ];
    
    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'jawatankuasa_staff', 'jawatankuasa_id', 'staff_id')
                    ->withPivot('peranan_dalam_jk', 'pemberat', 'tarikh_mula', 'tarikh_tamat', 'status', 'catatan')
                    ->wherePivot('status', 'aktif');
    }
    
    public function staffCount()
    {
        return $this->staff()->count();
    }
    
    public function sesi()
    {
        return $this->belongsToMany(Sesi::class, 'jawatankuasa_sesi')
                    ->withPivot('peranan', 'pemberat', 'tarikh_mula', 'tarikh_tamat', 'status')
                    ->withTimestamps();
    }
    
    public function sessions()
    {
        return $this->sesi();
    }
    
    public function keahlian()
    {
        return $this->hasMany(Keahlian::class);
    }
    
    // ==============================================
    // TAMBAH RELATIONSHIP INI UNTUK MESYUARAT
    // ==============================================
    
    /**
     * Get the members (ahli) of this committee through keahlian
     */
    public function ahli()
    {
        return $this->hasMany(Keahlian::class, 'jawatankuasa_id');
    }
    
    /**
     * Get meetings for this committee
     */
    public function mesyuarat()
    {
        return $this->hasMany(Mesyuarat::class, 'jawatankuasa_id');
    }

    public function perananYangAda()
{
    // Ambil peranan unik dari staff yang diassign ke jawatankuasa ini
    return $this->staff()
        ->wherePivot('status', 'aktif')
        ->distinct()
        ->pluck('peranan_dalam_jk');
}

public function peranan()
{
    return $this->belongsToMany(JenisJawatan::class, 'jawatankuasa_peranan', 'jawatankuasa_id', 'jenis_jawatan_id');
}

// Dalam Jawatankuasa.php
public function jenisJawatans()
{
    return $this->belongsToMany(
        JenisJawatan::class,
        'jawatankuasa_peranan',
        'jawatankuasa_id',
        'jenis_jawatan_id'
    )->withTimestamps();
}
}