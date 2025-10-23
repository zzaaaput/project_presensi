<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_divisi';
    protected $fillable = ['nama_divisi'];

    public function divisiKaryawan()
    {
        return $this->hasMany(DivisiKaryawan::class, 'divisi_id');
    }
}