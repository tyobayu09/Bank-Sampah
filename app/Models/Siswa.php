<?php

namespace App\Models;

// Ganti 'Model' dengan 'Authenticatable'
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable; // Tambahkan ini jika perlu notifikasi

class Siswa extends Authenticatable // <-- GANTI DI SINI
{
    use HasFactory, Notifiable; // Tambahkan Notifiable jika ada

    protected $table = 'siswa'; 

    protected $fillable = [
        'nama_siswa',
        'nisn',
        'tanggal_lahir',
        'kelas',
        'jenis_kelamin',
        'alamat',
        'username',
        'password',
        'saldo',
        'foto',
    ];

    /**
     * Bidang yang harus disembunyikan.
     */
    protected $hidden = [
        'password',
        'remember_token', // <-- TAMBAHKAN INI
    ];
}