<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class modelpeminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'nama_peminjam','kode_buku', 'tanggal_pinjam', 'tanggal_kembali','status_kembali'
    ];

    public function buku()
{
    return $this->belongsTo(modelbuku::class, 'kode_buku');
}

public function sudahDikembalikan()
{
    return !is_null($this->tanggal_dikembalikan);
}

}
