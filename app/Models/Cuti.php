<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cuti extends Model
{
    use HasFactory;

    protected $table = 'cuti';
    protected $primaryKey = 'id_cuti';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_cuti',
        'id_tentor',
        'id_tentor_pengganti',
        'id_jadwal',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'bukti',
        'status'
    ];

    public function tentor()
    {
        return $this->belongsTo(Tentor::class, 'id_tentor');
    }

    public function pengganti()
    {
        return $this->belongsTo(
            Tentor::class,
            'id_tentor_pengganti',
            'id_tentor'
        );
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }
}