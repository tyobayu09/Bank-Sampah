<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penarikan extends Model
{
    protected $table = 'penarikan';
    protected $fillable = ['siswa_id', 'jumlah'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}