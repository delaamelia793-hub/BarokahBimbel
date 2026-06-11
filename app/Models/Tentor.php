<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tentor extends Model
{
    use HasFactory;

    protected $table = 'tentor';
    protected $primaryKey = 'id_tentor';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tentor',
        'id_user',
        'nama_tentor',
        'alamat',
        'no_hp',
        'foto_profil',
        'status_tentor'
    ];

    // Relasi many-to-many ke Jadwal lewat pivot jadwal_tentor
    public function jadwal()
    {
        return $this->belongsToMany(
            Jadwal::class,
            'jadwal_tentor',
            'id_tentor',
            'id_jadwal'
        )->withTimestamps();
    }

    // Relasi ke absensi, cuti, dan gaji
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_tentor');
    }

    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'id_tentor');
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class, 'id_tentor');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}