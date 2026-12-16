<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'no_staf',
        'nama_staff',
        'nama',
        'email',
        'no_telefon',
        'jawatan',
        'gelaran',
        'department_id',
        'bidang_kepakaran',
        'status',
        'tarikh_mula_kerja',
        'alamat',
        'jenis_staff',
        'user_id',
        'jawatan_id'  // ← TAMBAH INI
    ];

    protected $dates = [
        'tarikh_mula_kerja',
        'created_at',
        'updated_at'
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function jawatankuasas()
    {
        return $this->belongsToMany(Jawatankuasa::class, 'jawatankuasa_staff')
                    ->withPivot('peranan_dalam_jk', 'pemberat', 'tarikh_mula', 'tarikh_tamat', 'status', 'catatan')
                    ->withTimestamps();
    }

    // ← TAMBAH RELATIONSHIP INI
    public function jawatan()
    {
        return $this->belongsTo(Jawatan::class);
    }

    public function keahlian()
    {
        return $this->hasMany(Keahlian::class);
    }

    public function getJenisStaffLabelAttribute()
    {
        return $this->jenis_staff === 'akademik' ? 'Akademik' : 'Sokongan';
    }

    public function getJenisStaffBadgeAttribute()
    {
        if ($this->jenis_staff === 'akademik') {
            return '<span class="badge badge-primary" style="background: #3498db; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px;">📚 Akademik</span>';
        } else {
            return '<span class="badge badge-success" style="background: #27ae60; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px;">🛠️ Sokongan</span>';
        }
    }
}