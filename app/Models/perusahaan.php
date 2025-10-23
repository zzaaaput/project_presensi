<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaan'; 
    protected $primaryKey = 'id';  

    protected $fillable = [
        'nama',
        'alamat',
        'latitude',
        'longitude',
    ];

    /**
     * Relasi ke model Karyawan
     * Satu perusahaan memiliki banyak karyawan
     */
    public function karyawans()
    {
        return $this->hasMany(Karyawan::class, 'perusahaan_id');
    }
}