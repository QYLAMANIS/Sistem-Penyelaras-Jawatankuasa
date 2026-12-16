<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    protected $table = 'committees';  // or 'jawatankuasas' - check your database
    
    protected $fillable = [
        'kod_jawatankuasa',
        'nama_jawatankuasa',
        'kategori',
        'bidang',
        'pemberat',
        'kategori_pemberat',
        'peranan',
        'objektif',
        'tarikh_penubuhan',
        'tarikh_tamat',
        'pengerusi',
        'setiausaha',
        'status'
    ];
    
    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'committee_staff', 'jawatankuasa_id', 'staff_id')
                    ->withPivot('peranan_dalam_jk', 'tarikh_mula', 'tarikh_tamat', 'status', 'catatan')
                    ->withTimestamps();
    }
    
    public function getStatusBadgeAttribute()
    {
        if ($this->status == 'aktif') {
            return '<span class="badge-status badge-normal">Aktif</span>';
        }
        return '<span class="badge-status badge-danger">Tidak Aktif</span>';
    }
}