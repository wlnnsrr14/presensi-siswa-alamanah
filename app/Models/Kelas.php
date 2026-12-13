<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; // tabelnya bernama "kelas", bukan "kelas" jamak/tunggal bawaan Laravel
    protected $fillable = ['nama_kelas', 'jurusan'];

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function riwayatKelas()
    {
        return $this->hasMany(RiwayatKelasSiswa::class, 'kelas_id');
    }
}
