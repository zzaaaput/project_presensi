<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawans';
    protected $primaryKey = 'karyawan_id';

    protected $fillable = [
        'user_id',
        'perusahaan_id',
        'nama',
        'alamat',
        'nip',
        'tanggal_lahir',
        'jenis_kelamin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function perusahaan() 
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'karyawan_id');
    }

    public function jabatans() {
        return $this->belongsToMany(Jabatan::class, 'jabatan_karyawan', 'karyawan_id', 'jabatan_id');
    }

    public function divisis() {
        return $this->belongsToMany(Divisi::class, 'divisi_karyawan', 'karyawan_id', 'divisi_id');
    }
}