<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPelantikan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_rujukan',
        'tajuk',
        'jawatankuasa_id',
        'staff_id',
        'peranan',
        'pengerusi',
        'setiausaha',
        'timbalan_pengerusi',
        'ahli_biasa',
        'ahli_eksekutif',
        'tarikh_lantikan',
        'tarikh_tamat',
        'tempat',
        'keterangan',
        'status',
        'ditandatangani_oleh'
    ];

    protected $casts = [
        'tarikh_lantikan' => 'datetime',
        'tarikh_tamat' => 'datetime',
        'ahli_biasa' => 'array',
        'ahli_eksekutif' => 'array',
    ];

    public function jawatankuasa()
    {
        return $this->belongsTo(Jawatankuasa::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function pegawaiPengesah()
    {
        return $this->belongsTo(Staff::class, 'ditandatangani_oleh');
    }

    public static function generateNoRujukan()
    {
        $year = date('Y');
        $month = date('m');
        $last = self::latest()->first();
        
        if ($last && $last->no_rujukan) {
            $lastNumber = (int) substr($last->no_rujukan, -3);
            $sequence = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $sequence = '001';
        }
        
        return "SP/FSKTM/{$year}/{$month}/{$sequence}";
    }
}