<?php
// app/Models/AgendaItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'agenda_id',
        'item_number',
        'title',
        'description',
        'sub_items',
        'level',
        'order'
    ];

    protected $casts = [
        'sub_items' => 'array'
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }

    public function getIndentClass(): string
    {
        return $this->level > 1 ? 'level-' . $this->level : '';
    }

    public function getFormattedItemNumber(): string
    {
        $parts = explode('.', $this->item_number);
        $last = array_pop($parts);
        return implode('.', $parts) . '.' . $last;
    }
}