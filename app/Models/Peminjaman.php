<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;
    
    // Konstanta konfigurasi peminjaman
    const DENDA_PER_HARI = 5000;     // Rp 5.000 per hari keterlambatan
    const DURASI_DEFAULT = 7;         // 7 hari durasi peminjaman default

    protected $fillable = [
        'siswa_id', 'buku_id', 'user_id',
        'tanggal_pinjam', 'tanggal_kembali',
        'durasi_pinjam', 'tenggat_kembali',
        'status', 'denda',
        'denda_terbayar', 'sisa_denda', 'status_denda'
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
    
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $table = 'peminjamans';

    public function pembayaranDendas()
    {
        return $this->hasMany(PembayaranDenda::class);
    }
}
