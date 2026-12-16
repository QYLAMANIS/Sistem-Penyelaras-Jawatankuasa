<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeahlianJawatankuasa extends Model
{
    use HasFactory;

    protected $table = 'keahlian_jawatankuasas';

    protected $fillable = [
        'staff_id',
        'jawatankuasa_id',
        'peranan',
        'pemberat',
        'tarikh_lantik',
        'tarikh_tamat',
        'status'
    ];

    protected $casts = [
        'tarikh_lantik' => 'date',
        'tarikh_tamat' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the staff member
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    /**
     * Get the committee
     */
    public function jawatankuasa(): BelongsTo
    {
        return $this->belongsTo(Jawatankuasa::class, 'jawatankuasa_id');
    }

    /**
     * Get peranan label
     */
    public function getPerananLabelAttribute()
    {
        $labels = [
            'pengerusi' => 'Pengerusi',
            'timbalan_pengerusi' => 'Timbalan Pengerusi',
            'setiausaha' => 'Setiausaha',
            'bendahari' => 'Bendahari',
            'ahli' => 'Ahli Jawatankuasa'
        ];

        return $labels[$this->peranan] ?? $this->peranan;
    }

    /**
     * Get status badge
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'aktif' => 'badge-success',
            'tidak_aktif' => 'badge-danger',
            'bersara' => 'badge-warning'
        ];

        return $badges[$this->status] ?? 'badge-secondary';
    }
}