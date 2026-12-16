<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesyuarat extends Model
{
    use HasFactory;

    protected $fillable = [
        'tajuk', 'jenis', 'tarikh', 'masa', 
        'tempat', 'status', 'path_surat'
    ];

    protected $casts = [
        'tarikh' => 'date',
        'masa' => 'datetime:H:i',
    ];

    // Relationship dengan Jawatankuasa (many-to-many)
    public function jawatankuasas()
    {
        return $this->belongsToMany(Jawatankuasa::class, 'mesyuarat_jawatankuasa');
    }

    // Relationship dengan Agenda (one-to-many)
    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    // Helper method untuk label status
    public function getStatusLabelAttribute()
    {
        $labels = [
            'akan_datang' => 'Akan Datang',
            'sedang_berlangsung' => 'Sedang Berlangsung',
            'selesai' => 'Selesai',
            'ditunda' => 'Ditunda'
        ];
        return $labels[$this->status] ?? $this->status;
    }

    // Helper method untuk badge status
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'akan_datang' => 'badge-primary',
            'sedang_berlangsung' => 'badge-warning',
            'selesai' => 'badge-success',
            'ditunda' => 'badge-danger'
        ];
        return $badges[$this->status] ?? 'badge-secondary';
    }

    // Helper method untuk label jenis
    public function getJenisLabelAttribute()
    {
        $labels = [
            'biasa' => 'Mesyuarat Biasa',
            'agung' => 'Mesyuarat Agung',
            'khas' => 'Mesyuarat Khas',
            'jawatankuasa' => 'Mesyuarat Jawatankuasa'
        ];
        return $labels[$this->jenis] ?? $this->jenis;
    }

    // Scope untuk status akan datang
    public function scopeAkanDatang($query)
    {
        return $query->where('status', 'akan_datang')
                     ->where('tarikh', '>=', now()->toDateString());
    }

    // Scope untuk status selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai')
                     ->orWhere('tarikh', '<', now()->toDateString());
    }
}