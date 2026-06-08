<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'kd_dosen';
    public $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['kd_dosen','nama_dosen','alamat'];
}
