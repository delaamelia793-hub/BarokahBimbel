<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalPengganti extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pengganti';
    protected $primaryKey = 'id_pengganti';

    protected $fillable = [
        'id_jadwal',
        'id_tentor_asli',
        'id_tentor_pengganti',
        'tanggal'
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }

    public function tentorAsli()
    {
        return $this->belongsTo(Tentor::class, 'id_tentor_asli');
    }

    public function tentorPengganti()
    {
        return $this->belongsTo(Tentor::class, 'id_tentor_pengganti');
    }
}