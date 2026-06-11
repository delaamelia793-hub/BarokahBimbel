<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gaji';
    protected $primaryKey = 'id_gaji';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_gaji',
        'id_tentor',
        'bulan',
        'tahun',
        'total_hadir',
        'total_gaji',
        'status_pembayaran',
        'tanggal_diterima' ,
        'tanggal_bayar'
    ];

    // Relasi ke Tentor
    public function tentor()
    {
        return $this->belongsTo(Tentor::class, 'id_tentor', 'id_tentor');
    }

    // Hitung total gaji otomatis
    // $tarif_per_hadir bisa diambil dari Kelas yang diajar tentor
    public function hitungTotalGaji($tarif_per_hadir)
    {
        $this->total_gaji = $this->total_hadir * $tarif_per_hadir;
        return $this->total_gaji;
    }
}
