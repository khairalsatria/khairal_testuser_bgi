<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    public $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['nim','nama','alamat','kd_prodi'];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'kd_prodi', 'kd_prodi');
    }
}
