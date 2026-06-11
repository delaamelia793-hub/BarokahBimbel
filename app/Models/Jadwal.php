<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_jadwal',
        'id_kelas',
        'hari',
        'tanggal'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // Many-to-One ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // Many-to-Many ke tentor
    public function tentor()
    {
        return $this->belongsToMany(
            Tentor::class,
            'jadwal_tentor',
            'id_jadwal',
            'id_tentor'
        )->withTimestamps();
    }

    // One-to-Many ke jadwal pengganti
    public function pengganti()
    {
        return $this->hasMany(JadwalPengganti::class, 'id_jadwal', 'id_jadwal');
    }

    // One-to-Many ke absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_jadwal', 'id_jadwal');
    }
}