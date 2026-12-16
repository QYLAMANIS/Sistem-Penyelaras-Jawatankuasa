<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePosition extends Model
{
    protected $table = 'role_positions';
    
    protected $fillable = [
        'kod_jawatan',
        'nama_jawatan',
        'kategori',
        'pemberat',
        'deskripsi_tugas',
        'kelayakan',
        'status'
    ];
    
    // Relationship with Staff (many-to-many)
    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'role_position_staff')
                    ->withPivot('tarikh_mula', 'tarikh_tamat', 'status', 'catatan')
                    ->withTimestamps();
    }
    
    // Get active staff in this position
    public function activeStaff()
    {
        return $this->belongsToMany(Staff::class, 'role_position_staff')
                    ->wherePivot('status', 'aktif')
                    ->withPivot('tarikh_mula');
    }
    
    // Accessor for status badge
    public function getStatusBadgeAttribute()
    {
        if ($this->status == 'aktif') {
            return '<span class="badge-status badge-normal">Aktif</span>';
        }
        return '<span class="badge-status badge-danger">Tidak Aktif</span>';
    }
    
    // Accessor for category badge
    public function getCategoryBadgeAttribute()
    {
        $badges = [
            'Akademik' => '<span class="badge-status" style="background: #3498db;">Akademik</span>',
            'Pentadbiran' => '<span class="badge-status" style="background: #2ecc71;">Pentadbiran</span>',
            'Sokongan' => '<span class="badge-status" style="background: #f39c12;">Sokongan</span>',
        ];
        
        return $badges[$this->kategori] ?? '<span class="badge-status">Lain-lain</span>';
    }
}