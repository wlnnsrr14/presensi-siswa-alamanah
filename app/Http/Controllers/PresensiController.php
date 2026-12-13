<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $kelasId = $request->kelas_id;
        $today = Carbon::today()->format('Y-m-d');
        if ($request->filled('tanggal') && $request->tanggal > $today) {
            return redirect()->route('presensi.index', [
                'kelas_id' => $request->kelas_id,
                'tanggal' => $today,
            ])->with('error', 'Tanggal presensi tidak dapat melebihi hari ini.');
        }

        $tanggal = $request->tanggal ?? $today;

        $siswaList = collect();
        $presensiExisting = collect();

        if ($kelasId) {
            $siswaList = Siswa::where('kelas_id', $kelasId)->whereIn('status', ['aktif', 'tinggal'])->orderBy('nama')->get();

            $presensiExisting = Presensi::where('tanggal', $tanggal)
                ->whereIn('siswa_id', $siswaList->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('presensi.index', compact('kelasList', 'kelasId', 'tanggal', 'siswaList', 'presensiExisting'));
    }

    public function store(Request $request)
    {
        $today = Carbon::today()->format('Y-m-d');
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date|before_or_equal:' . $today,
            'status' => 'required|array',
            'status.*' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ], [
            'tanggal.before_or_equal' => 'Presensi tidak dapat diisi untuk tanggal yang akan datang (besok atau seterusnya).',
        ]);

        foreach ($validated['status'] as $siswaId => $status) {
            Presensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'tanggal' => $validated['tanggal']],
                ['status' => $status, 'user_id' => auth()->id()]
            );
        }

        return redirect()->route('presensi.index', [
            'kelas_id' => $validated['kelas_id'],
            'tanggal' => $validated['tanggal'],
        ])->with('status', 'Presensi berhasil disimpan.');
    }
}