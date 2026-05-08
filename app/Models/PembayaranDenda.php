<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranDenda extends Model
{
    protected $fillable = [
        'peminjaman_id', 'jumlah_bayar', 'sisa_denda', 
        'jenis', 'keterangan', 'user_id'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
