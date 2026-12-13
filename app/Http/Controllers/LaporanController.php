<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\RiwayatKelasSiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function getSemesterDateRange($tahunAkademik, $semester = 'ganjil')
    {
        if (preg_match('/^(\d{4})[\/\-](\d{4})$/', trim($tahunAkademik ?? ''), $m)) {
            $startY = (int)$m[1];
            $endY = (int)$m[2];
        } elseif (preg_match('/^(\d{4})$/', trim($tahunAkademik ?? ''), $m)) {
            $startY = (int)$m[1];
            $endY = $startY + 1;
        } else {
            $startY = (int)date('Y');
            $endY = $startY + 1;
        }

        $sem = strtolower($semester ?? 'ganjil');
        if ($sem === 'genap') {
            return [
                'dari' => "{$endY}-01-01",
                'sampai' => "{$endY}-06-30",
                'label' => 'Semester Genap',
            ];
        } else {
            return [
                'dari' => "{$startY}-07-01",
                'sampai' => "{$startY}-12-31",
                'label' => 'Semester Ganjil',
            ];
        }
    }

    private function hitungRekap($kelasId = null, $dariTanggal = null, $sampaiTanggal = null, $search = null, $tahunAkademik = null, $semester = 'ganjil')
    {
        $hasRiwayat = RiwayatKelasSiswa::where('tahun_akademik', $tahunAkademik)->exists();
        $semFormatted = strtolower($semester ?? 'ganjil') === 'genap' ? 'Genap' : 'Ganjil';

        if ($hasRiwayat) {
            $query = RiwayatKelasSiswa::with(['siswa', 'kelas'])
                ->where('tahun_akademik', $tahunAkademik)
                ->whereIn('status', ['aktif', 'tinggal']);

            if (!empty($semester)) {
                $query->where(function ($q) use ($semFormatted) {
                    $q->where('semester', $semFormatted)
                      ->orWhere('semester', 'Semua');
                });
            }

            if (!empty($kelasId) && $kelasId !== 'semua') {
                $query->where('kelas_id', $kelasId);
            }

            if (!empty($search)) {
                $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('id_siswa', 'like', '%' . $search . '%');
                });
            }

            $riwayatList = $query->get()->sortBy([
                ['kelas.nama_kelas', 'asc'],
                ['siswa.nama', 'asc'],
            ])->values();

            $siswaList = $riwayatList->map(function ($r) {
                return (object)[
                    'id' => $r->siswa->id,
                    'id_siswa' => $r->siswa->id_siswa,
                    'nama' => $r->siswa->nama,
                    'kelas' => $r->kelas,
                    'tahun_akademik' => $r->tahun_akademik,
                    'status' => $r->status,
                ];
            });
        } else {
            $query = Siswa::with('kelas')
                ->whereIn('status', ['aktif', 'tinggal']);

            if (!empty($kelasId) && $kelasId !== 'semua') {
                $query->where('kelas_id', $kelasId);
            }

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('id_siswa', 'like', '%' . $search . '%');
                });
            }

            if (!empty($tahunAkademik) && $tahunAkademik !== 'semua') {
                $query->where('tahun_akademik', 'like', '%' . trim($tahunAkademik) . '%');
            }

            $siswaList = $query->get()->sortBy([
                ['kelas.nama_kelas', 'asc'],
                ['nama', 'asc'],
            ])->values();
        }

        // Optimasi: Muat seluruh data presensi untuk siswa terpilih dalam 1 query aggregate
        $siswaIds = $siswaList->pluck('id')->filter()->unique()->values();
        $allPresensi = Presensi::whereIn('siswa_id', $siswaIds)
            ->whereBetween('tanggal', [$dariTanggal, $sampaiTanggal])
            ->get()
            ->groupBy('siswa_id');

        $rekap = $siswaList->map(function ($s) use ($allPresensi) {
            $presensi = $allPresensi->get($s->id, collect());

            $hadir = $presensi->where('status', 'Hadir')->count();
            $izin  = $presensi->where('status', 'Izin')->count();
            $sakit = $presensi->where('status', 'Sakit')->count();
            $alpa  = $presensi->where('status', 'Alpa')->count();
            $total = $hadir + $izin + $sakit + $alpa;
            $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

            return [
                'id_siswa' => $s->id_siswa,
                'nama' => $s->nama,
                'kelas' => $s->kelas?->nama_kelas ?? '-',
                'tahun_akademik' => $s->tahun_akademik ?? '-',
                'status_siswa' => $s->status ?? 'aktif',
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'total' => $total,
                'persentase' => $persentase,
                'status_warning' => $persentase >= 90 ? 'aman' : ($persentase >= 75 ? 'pantau' : 'perhatian'),
            ];
        });

        $ringkasan = [
            'total_siswa' => $siswaList->count(),
            'total_hadir' => $rekap->sum('hadir'),
            'total_izin'  => $rekap->sum('izin'),
            'total_sakit' => $rekap->sum('sakit'),
            'total_alpa'  => $rekap->sum('alpa'),
        ];

        return [$rekap, $ringkasan];
    }

    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $tahunList = RiwayatKelasSiswa::distinct()
            ->pluck('tahun_akademik')
            ->merge(Siswa::whereNotNull('tahun_akademik')->distinct()->pluck('tahun_akademik'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $kelasId = $request->get('kelas_id', 'semua');
        $search = $request->get('search');
        $semester = $request->get('semester', 'ganjil');

        // Jika belum ada filter tahun ajaran (pertama buka), default ke tahun ajaran terbaru
        $defaultTahun = $tahunList->first() ?? '';
        $tahunAkademik = $request->has('tahun_akademik')
            ? $request->get('tahun_akademik')
            : $defaultTahun;

        // Rentang tanggal otomatis sesuai Semester jika user tidak mengubah tanggal manual
        $dateRange = $this->getSemesterDateRange($tahunAkademik, $semester);
        $dariTanggal = $request->dari_tanggal ?? $dateRange['dari'];
        $sampaiTanggal = $request->sampai_tanggal ?? $dateRange['sampai'];

        // Tahun ajaran tidak boleh kosong
        if (empty(trim($tahunAkademik ?? ''))) {
            $rekap = collect();
            $ringkasan = null;
            $isSemuaKelas = (empty($kelasId) || $kelasId === 'semua');
            $kelasNama = !$isSemuaKelas
                ? (Kelas::find($kelasId)?->nama_kelas ?? 'Kelas Tidak Ditemukan')
                : 'Semua Kelas';

            return view('laporan.index', compact(
                'kelasList', 'tahunList', 'kelasId', 'dariTanggal', 'sampaiTanggal',
                'search', 'tahunAkademik', 'semester', 'rekap', 'ringkasan', 'kelasNama', 'isSemuaKelas'
            ))->withErrors(['tahun_akademik' => 'Tahun Ajaran wajib diisi.']);
        }

        [$rekap, $ringkasan] = $this->hitungRekap($kelasId, $dariTanggal, $sampaiTanggal, $search, $tahunAkademik, $semester);

        $isSemuaKelas = (empty($kelasId) || $kelasId === 'semua');
        $kelasNama = !$isSemuaKelas
            ? (Kelas::find($kelasId)?->nama_kelas ?? 'Kelas Tidak Ditemukan')
            : 'Semua Kelas';

        $semesterLabel = $dateRange['label'];

        return view('laporan.index', compact(
            'kelasList', 'tahunList', 'kelasId', 'dariTanggal', 'sampaiTanggal',
            'search', 'tahunAkademik', 'semester', 'semesterLabel', 'rekap', 'ringkasan', 'kelasNama', 'isSemuaKelas'
        ));
    }

    public function downloadPdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'nullable|string',
            'dari_tanggal' => 'required|date',
            'sampai_tanggal' => 'required|date',
            'search' => 'nullable|string',
            'tahun_akademik' => 'required|string',
            'semester' => 'nullable|string',
        ], [
            'tahun_akademik.required' => 'Tahun Ajaran wajib diisi.',
        ]);

        $kelasId = $request->get('kelas_id', 'semua');
        $search = $request->get('search');
        $tahunAkademik = $request->get('tahun_akademik');
        $semester = $request->get('semester', 'ganjil');
        $dariTanggal = $request->dari_tanggal;
        $sampaiTanggal = $request->sampai_tanggal;

        if (empty(trim($tahunAkademik ?? ''))) {
            return redirect()->route('laporan.index', $request->query())
                ->withErrors(['tahun_akademik' => 'Tahun Ajaran wajib diisi.']);
        }

        [$rekap, $ringkasan] = $this->hitungRekap($kelasId, $dariTanggal, $sampaiTanggal, $search, $tahunAkademik, $semester);

        $isSemuaKelas = (empty($kelasId) || $kelasId === 'semua');
        $kelasNama = $isSemuaKelas
            ? 'Semua Kelas'
            : (Kelas::find($kelasId)?->nama_kelas ?? 'Semua Kelas');

        $sem = strtolower($semester);
        $semesterLabel = $sem === 'genap' ? 'Semester Genap' : 'Semester Ganjil';

        // Otomatis ambil data Kepala Sekolah dari tabel users
        $kepalaSekolah = User::where('role', 'kepala_sekolah')->first();
        $namaKepsek = $kepalaSekolah ? $kepalaSekolah->nama : 'Faatih Ghozwatul Fikri, S.T.,M.Pd.';

        $pdf = Pdf::loadView('laporan.pdf', [
            'rekap' => $rekap,
            'ringkasan' => $ringkasan,
            'kelasNama' => $kelasNama,
            'isSemuaKelas' => $isSemuaKelas,
            'dariTanggal' => $dariTanggal,
            'sampaiTanggal' => $sampaiTanggal,
            'search' => $search,
            'tahunAkademik' => $tahunAkademik,
            'semesterLabel' => $semesterLabel,
            'namaKepsek' => $namaKepsek,
        ])->setPaper('a4', 'portrait');

        $safeKelas = Str::slug($kelasNama);
        $safeSem = Str::slug($semesterLabel);
        $safeTahun = Str::slug($tahunAkademik ?? 'semua');
        return $pdf->download('laporan-presensi-' . $safeKelas . '-' . $safeTahun . '-' . $safeSem . '.pdf');
    }
}