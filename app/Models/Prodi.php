<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';
    protected $primaryKey = 'kd_prodi';
    public $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['kd_prodi','nama_prodi','kd_dosen'];

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'kd_prodi', 'kd_prodi');
    }
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'kd_dosen', 'kd_dosen');
    }
}
