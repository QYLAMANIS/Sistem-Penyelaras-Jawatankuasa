<?php
// app/Models/MeetingMinute.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingMinute extends Model
{
    use HasFactory;

    protected $fillable = [
        'agenda_id',
        'minutes_reference',
        'content',
        'file_path'
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }
}