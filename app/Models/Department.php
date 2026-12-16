<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';
    
    protected $fillable = [
        'kod_department',
        'nama_department',  // ← PASTIKAN ADA NI
        'ketua_jabatan',
        'status',
        'deskripsi',
        'fakulti_id'
    ];
    
    // Optional: Add accessor to make sure it works
    public function getNamaDepartmentAttribute($value)
    {
        return $value ?? 'No Name';
    }

    public function staff()
{
    return $this->hasMany(Staff::class, 'jabatan_id');
}

   } 