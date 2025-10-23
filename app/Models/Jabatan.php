<?
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_jabatan';
    protected $fillable = ['nama_jabatan'];

    public function karyawans() {
        return $this->belongsToMany(Karyawan::class, 'jabatan_karyawan', 'jabatan_id', 'karyawan_id');
    }

    public function jabatanKaryawan()
    {
        return $this->hasMany(JabatanKaryawan::class, 'id_jabatan');
    }
}