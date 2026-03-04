<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class modelbuku extends Model
{
    use HasFactory;
    protected $primaryKey = "id";
    protected $table = "bukus";
    protected $fillable = [
        'kode_buku','judul', 'pengarang', 'penerbit', 'tahun_terbit', 'kategori', 'stok'
    ];

    public function peminjaman()
{
    return $this->hasMany(peminjaman::class);
}

}
