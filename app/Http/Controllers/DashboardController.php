<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Presensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        $statistikPresensi = [
            'hadir' => Presensi::whereDate('tanggal', $hariIni)->where('status', 'Hadir')->count(),
            'izin'  => Presensi::whereDate('tanggal', $hariIni)->where('status', 'Izin')->count(),
            'sakit' => Presensi::whereDate('tanggal', $hariIni)->where('status', 'Sakit')->count(),
            'alpa'  => Presensi::whereDate('tanggal', $hariIni)->where('status', 'Alpa')->count(),
        ];

        $kelasSudahInput = Presensi::whereDate('tanggal', $hariIni)
            ->join('siswa', 'presensi.siswa_id', '=', 'siswa.id')
            ->distinct()->pluck('siswa.kelas_id');
        $kelasBelumInput = Kelas::whereNotIn('id', $kelasSudahInput)->get();

        // Data grafik: 7 hari terakhir (Optimasi: 1 query aggregate alih-alih 28 query individual)
        $grafikLabel = [];
        $grafikHadir = [];
        $grafikIzin  = [];
        $grafikSakit = [];
        $grafikAlpa  = [];

        $startDate = Carbon::today()->subDays(6)->format('Y-m-d');
        $endDate = Carbon::today()->format('Y-m-d');

        $chartCounts = Presensi::whereBetween('tanggal', [$startDate, $endDate])
            ->select('tanggal', 'status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('tanggal', 'status')
            ->get();

        $chartMap = [];
        foreach ($chartCounts as $c) {
            $tglStr = is_string($c->tanggal) ? substr($c->tanggal, 0, 10) : $c->tanggal->format('Y-m-d');
            $chartMap[$tglStr][$c->status] = (int)$c->total;
        }

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $tglKey = $tanggal->format('Y-m-d');
            $grafikLabel[] = $tanggal->translatedFormat('d M');
            $grafikHadir[] = $chartMap[$tglKey]['Hadir'] ?? 0;
            $grafikIzin[]  = $chartMap[$tglKey]['Izin'] ?? 0;
            $grafikSakit[] = $chartMap[$tglKey]['Sakit'] ?? 0;
            $grafikAlpa[]  = $chartMap[$tglKey]['Alpa'] ?? 0;
        }

        $dataGrafik = compact('grafikLabel', 'grafikHadir', 'grafikIzin', 'grafikSakit', 'grafikAlpa');

        // Early Warning: hitung persentase kehadiran bulan ini per siswa (Optimasi: 1 query alih-alih 700+ query)
        $bulanMulai = Carbon::now()->startOfMonth()->format('Y-m-d');
        $bulanAkhir = Carbon::today()->format('Y-m-d');

        $allPresensiBulanIni = Presensi::whereBetween('tanggal', [$bulanMulai, $bulanAkhir])
            ->get()
            ->groupBy('siswa_id');

        $earlyWarning = Siswa::with('kelas')
            ->where(function ($q) {
                $q->where('status', 'aktif')->orWhereNull('status')->orWhere('status', '');
            })
            ->get()
            ->map(function ($siswa) use ($allPresensiBulanIni) {
                $presensi = $allPresensiBulanIni->get($siswa->id, collect());

                $total = $presensi->count();
                if ($total === 0) return null;

                $hadir = $presensi->where('status', 'Hadir')->count();
                $izin  = $presensi->where('status', 'Izin')->count();
                $sakit = $presensi->where('status', 'Sakit')->count();
                $alpa  = $presensi->where('status', 'Alpa')->count();

                // Persentase = hadir / total (izin & sakit tetap mengurangi jika terlalu banyak)
                $persentase = round(($hadir / $total) * 100, 1);
                $status = $persentase >= 90 ? 'aman' : ($persentase >= 75 ? 'pantau' : 'perhatian');

                return [
                    'siswa_id'   => $siswa->id,
                    'nama'       => $siswa->nama,
                    'kelas'      => $siswa->kelas?->nama_kelas ?? '-',
                    'persentase' => $persentase,
                    'hadir'      => $hadir,
                    'izin'       => $izin,
                    'sakit'      => $sakit,
                    'alpa'       => $alpa,
                    'status'     => $status,
                ];
            })
            ->filter()
            ->values();

        $earlyWarningSummary = [
            'perhatian' => $earlyWarning->where('status', 'perhatian')->count(),
            'pantau'    => $earlyWarning->where('status', 'pantau')->count(),
            'aman'      => $earlyWarning->where('status', 'aman')->count(),
        ];

        $siswaPerhatian = $earlyWarning->where('status', 'perhatian')
            ->sortBy('persentase')->values();
        $siswaPantau = $earlyWarning->where('status', 'pantau')
            ->sortBy('persentase')->values();
        $siswaAman = $earlyWarning->where('status', 'aman')
            ->sortBy('persentase')->values();

        if (auth()->user()->isAdmin()) {
            $totalSiswa     = Siswa::where('status', 'aktif')->count();
            $totalLaki      = Siswa::where('status', 'aktif')->where('jenis_kelamin', 'Laki-laki')->count();
            $totalPerempuan = Siswa::where('status', 'aktif')->where('jenis_kelamin', 'Perempuan')->count();
            $totalLulus     = Siswa::where('status', 'lulus')->count();

            return view('dashboard.admin', compact(
                'statistikPresensi', 'kelasBelumInput',
                'totalSiswa', 'totalLaki', 'totalPerempuan', 'totalLulus', 'dataGrafik',
                'earlyWarning', 'earlyWarningSummary', 'siswaPerhatian', 'siswaPantau', 'siswaAman'
            ));
        }

        return view('dashboard.user', compact(
            'statistikPresensi', 'kelasBelumInput', 'dataGrafik',
            'earlyWarning', 'earlyWarningSummary', 'siswaPerhatian', 'siswaPantau', 'siswaAman'
        ));
    }
}