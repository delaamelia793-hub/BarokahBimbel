<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'id_kelas',
        'nama_kelas',
        'tarif_per_hadir'
    ];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_kelas');
    }
}