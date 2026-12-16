<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    public function jawatankuasa()
{
    return $this->belongsToMany(Jawatankuasa::class, 'jawatankuasa_sesi');
}
}
