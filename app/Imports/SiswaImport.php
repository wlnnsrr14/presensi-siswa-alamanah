<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\RiwayatKelasSiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $tahunAkademikDefault;
    private $semesterDefault;
    public int $inserted = 0;
    public int $updated = 0;
    public int $skipped = 0;

    public function __construct($tahunAkademikDefault = null, $semesterDefault = 'Ganjil')
    {
        $this->tahunAkademikDefault = $tahunAkademikDefault;
        $this->semesterDefault = $semesterDefault;
    }

    public function model(array $row)
    {
        $namaKelas = isset($row['kelas']) ? trim((string)$row['kelas']) : (isset($row['nama_kelas']) ? trim((string)$row['nama_kelas']) : null);
        $kelas = Kelas::where('nama_kelas', $namaKelas)->first();

        if (!$kelas) {
            $this->skipped++;
            return null; // baris dilewati kalau nama kelas tidak ditemukan
        }

        // Resolusi NIS / ID Siswa (mendukung: nis, id_siswa, nipd, nisn, nomor_induk)
        $idSiswa = null;
        foreach (['nis', 'id_siswa', 'nipd', 'nisn', 'nomor_induk', 'no_induk'] as $key) {
            if (isset($row[$key]) && trim((string)$row[$key]) !== '') {
                $idSiswa = trim((string)$row[$key]);
                break;
            }
        }

        if (empty($idSiswa)) {
            $this->skipped++;
            return null; // baris dilewati jika NIS kosong
        }

        // Resolusi & Normalisasi Jenis Kelamin (mendukung: L, P, Laki-laki, Perempuan, pria, wanita, dll.)
        $jkRaw = '';
        foreach (['jenis_kelamin', 'jk', 'gender', 'sex'] as $key) {
            if (isset($row[$key]) && trim((string)$row[$key]) !== '') {
                $jkRaw = trim((string)$row[$key]);
                break;
            }
        }

        $jkUpper = strtoupper($jkRaw);
        if ($jkUpper === 'L' || str_contains($jkUpper, 'LAKI') || $jkUpper === 'PRIA' || $jkUpper === 'M' || $jkUpper === 'MALE') {
            $jenisKelamin = 'Laki-laki';
        } elseif ($jkUpper === 'P' || str_contains($jkUpper, 'PEREMPUAN') || $jkUpper === 'WANITA' || $jkUpper === 'F' || $jkUpper === 'FEMALE') {
            $jenisKelamin = 'Perempuan';
        } else {
            $jenisKelamin = $jkRaw ?: 'Laki-laki';
        }

        $tahunAkademik = !empty($row['tahun_akademik']) ? trim((string)$row['tahun_akademik']) : $this->tahunAkademikDefault;
        $semester = !empty($row['semester']) ? trim((string)$row['semester']) : $this->semesterDefault;
        $nama = isset($row['nama']) ? trim((string)$row['nama']) : (isset($row['nama_siswa']) ? trim((string)$row['nama_siswa']) : '');

        if (empty($nama)) {
            $this->skipped++;
            return null;
        }

        $nama = ucwords(strtolower(trim($nama)));

        $siswa = Siswa::where('id_siswa', $idSiswa)->first();
        if ($siswa) {
            $siswa->update([
                'nama' => $nama,
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => $jenisKelamin,
                'tahun_akademik' => $tahunAkademik,
                'semester' => $semester,
                'status' => 'aktif',
            ]);

            RiwayatKelasSiswa::updateOrCreate([
                'siswa_id' => $siswa->id,
                'tahun_akademik' => $tahunAkademik,
                'semester' => $semester,
            ], [
                'kelas_id' => $kelas->id,
                'status' => 'aktif',
            ]);

            $this->updated++;

            return null;
        }

        $newSiswa = Siswa::create([
            'id_siswa' => $idSiswa,
            'nama' => $nama,
            'kelas_id' => $kelas->id,
            'jenis_kelamin' => $jenisKelamin,
            'tahun_akademik' => $tahunAkademik,
            'semester' => $semester,
            'status' => 'aktif',
        ]);

        RiwayatKelasSiswa::create([
            'siswa_id' => $newSiswa->id,
            'kelas_id' => $kelas->id,
            'tahun_akademik' => $tahunAkademik,
            'semester' => $semester,
            'status' => 'aktif',
        ]);

        $this->inserted++;

        return $newSiswa;
    }
}
