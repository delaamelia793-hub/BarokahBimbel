<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'id_absensi',
        'id_tentor',
        'id_jadwal',
        'tanggal',
        'jam_masuk',
        'foto_bukti',
        'foto_kegiatan',
        'catatan',
        'status',
        'latitude',
        'longitude',
        'jarak',
        'status_lokasi'
    ];

    public function tentor()
    {
        return $this->belongsTo(Tentor::class, 'id_tentor');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }
}