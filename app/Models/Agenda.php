<?php
// app/Models/Agenda.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'reference_no',
        'jawatankuasa',
        'mesyuarat_id',
        'meeting_date',
        'meeting_time',
        'venue',
        'sequence_number',
        'year',
        'items',
        'description',
        'status'
    ];

    protected $casts = [
        'items' => 'array',
        'meeting_date' => 'date',
        'meeting_time' => 'datetime',
    ];

    // Relationship with Mesyuarat
    public function mesyuarat(): BelongsTo
    {
        return $this->belongsTo(Mesyuarat::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AgendaItem::class);
    }

    public function minutes(): HasMany
    {
        return $this->hasMany(MeetingMinute::class);
    }


    
    public function getFormattedReference(): string
    {
        return "Bil. {$this->sequence_number} / {$this->year}";
    }
}