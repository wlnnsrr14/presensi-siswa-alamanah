<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $fillable = ['id_siswa', 'nama', 'kelas_id', 'jenis_kelamin', 'tahun_akademik', 'semester', 'status'];

    public function getNamaAttribute($value)
    {
        return ucwords(strtolower(trim((string)$value)));
    }

    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = ucwords(strtolower(trim((string)$value)));
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeLulus($query)
    {
        return $query->where('status', 'lulus');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }

    public function riwayatKelas()
    {
        return $this->hasMany(RiwayatKelasSiswa::class, 'siswa_id');
    }
}