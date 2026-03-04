<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class modelpengunjung extends Model
{
    use HasFactory;

    protected $table = 'modelpengunjung';

    protected $fillable = [
        'nama',
        'email',
        'tanggal_kunjungan',
        'waktu_kunjungan',
    ];
}
