<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\RiwayatKelasSiswa;
use App\Models\Presensi;
use App\Imports\SiswaImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        // Daftar semua tahun akademik yang ada di database
        $tahunList = RiwayatKelasSiswa::distinct()
            ->pluck('tahun_akademik')
            ->merge(Siswa::whereNotNull('tahun_akademik')->distinct()->pluck('tahun_akademik'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $tahunDefault = Siswa::where('status', 'aktif')->latest()->value('tahun_akademik')
            ?? RiwayatKelasSiswa::latest()->value('tahun_akademik')
            ?? '2025/2026';

        // Tahun Akademik wajib diisi (default ke tahun aktif terkini jika tidak diisi)
        $tahunAkademik = $request->filled('tahun_akademik') ? trim($request->get('tahun_akademik')) : $tahunDefault;
        $semester = $request->get('semester', 'Ganjil');
        $kelasId = $request->get('kelas_id');
        $search = $request->get('search');

        // Status tab: 'aktif' atau 'lulus' (tab 'semua' telah dihapus)
        $status = $request->get('status', 'aktif');
        if (!in_array($status, ['aktif', 'lulus'])) {
            $status = 'aktif';
        }

        // Hitung statistik tab status (Aktif, Lulus, Total)
        // Siswa yang tinggal kelas tetap dihitung ke dalam kategori 'Aktif' karena masih aktif bersekolah
        $baseCountQuery = RiwayatKelasSiswa::where('tahun_akademik', $tahunAkademik);
        if ($request->filled('kelas_id')) {
            $baseCountQuery->where('kelas_id', $kelasId);
        }

        $aktifCountQuery = (clone $baseCountQuery)->whereIn('status', ['aktif', 'tinggal']);
        if ($semester && $semester !== 'semua') {
            $aktifCountQuery->where(function ($q) use ($semester) {
                $q->where('semester', $semester)->orWhere('semester', 'Semua');
            });
        }
        $countAktif = $aktifCountQuery->count();

        // Hitung siswa lulus (cek riwayat, jika tidak ada cek tabel siswa pada tahun akademik tersebut)
        $countLulus = (clone $baseCountQuery)->where('status', 'lulus')->count();
        if ($countLulus === 0) {
            $countLulus = Siswa::where('status', 'lulus')
                ->where('tahun_akademik', $tahunAkademik)
                ->when($request->filled('kelas_id'), fn($q) => $q->where('kelas_id', $kelasId))
                ->count();
        }
        $countTotal = $countAktif + $countLulus;

        // Safety fallback jika belum tercatat di riwayat_kelas_siswa
        if ($countTotal === 0) {
            $baseCountQuery = Siswa::where('tahun_akademik', $tahunAkademik);
            if ($request->filled('kelas_id')) {
                $baseCountQuery->where('kelas_id', $kelasId);
            }
            $aktifCountQuery = (clone $baseCountQuery)->whereIn('status', ['aktif', 'tinggal']);
            if ($semester && $semester !== 'semua') {
                $aktifCountQuery->where(function ($q) use ($semester) {
                    $q->where('semester', $semester)->orWhere('semester', 'Semua');
                });
            }
            $countAktif = $aktifCountQuery->count();
            $countLulus = (clone $baseCountQuery)->where('status', 'lulus')->count();
            $countTotal = $countAktif + $countLulus;
        }

        // Query data siswa
        if ($status === 'lulus') {
            // Khusus tab LULUS: ambil dari riwayat jika ada, atau dari tabel Siswa
            $hasRiwayatLulus = RiwayatKelasSiswa::where('tahun_akademik', $tahunAkademik)->where('status', 'lulus')->exists();
            if ($hasRiwayatLulus) {
                $query = RiwayatKelasSiswa::with(['siswa', 'kelas'])
                    ->where('tahun_akademik', $tahunAkademik)
                    ->where('status', 'lulus');

                if ($request->filled('kelas_id')) {
                    $query->where('kelas_id', $kelasId);
                }

                if ($request->filled('search')) {
                    $query->whereHas('siswa', function ($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('id_siswa', 'like', '%' . $search . '%');
                    });
                }

                $riwayatPaginator = $query->paginate(10)->withQueryString();
                $riwayatPaginator->getCollection()->transform(function ($r) {
                    $s = $r->siswa;
                    if ($s) {
                        $s->kelas = $r->kelas;
                        $s->tahun_akademik = $r->tahun_akademik;
                        $s->semester = $r->semester;
                        $s->status = $r->status;
                        return $s;
                    }
                    return $r;
                });
                $siswa = $riwayatPaginator;
            } else {
                $query = Siswa::with('kelas')
                    ->where('status', 'lulus')
                    ->where('tahun_akademik', $tahunAkademik);

                if ($request->filled('kelas_id')) {
                    $query->where('kelas_id', $kelasId);
                }

                if ($request->filled('search')) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('id_siswa', 'like', '%' . $search . '%');
                    });
                }

                $siswa = $query->orderBy('nama')->paginate(10)->withQueryString();
            }
        } else {
            // Tab AKTIF atau SEMUA
            $hasRiwayat = RiwayatKelasSiswa::where('tahun_akademik', $tahunAkademik)->exists();

            if ($hasRiwayat) {
                $query = RiwayatKelasSiswa::with(['siswa', 'kelas'])
                    ->where('tahun_akademik', $tahunAkademik);

                if ($status === 'aktif') {
                    $query->whereIn('status', ['aktif', 'tinggal']);
                }

                if ($semester && $semester !== 'semua') {
                    $query->where(function ($q) use ($semester) {
                        $q->where('semester', $semester)->orWhere('semester', 'Semua');
                    });
                }

                if ($request->filled('kelas_id')) {
                    $query->where('kelas_id', $kelasId);
                }

                if ($request->filled('search')) {
                    $query->whereHas('siswa', function ($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('id_siswa', 'like', '%' . $search . '%');
                    });
                }

                $riwayatPaginator = $query->paginate(10)->withQueryString();

                // Transform item agar view bisa mengakses properti siswa beserta kelas & status historisnya
                $riwayatPaginator->getCollection()->transform(function ($r) {
                    $s = $r->siswa;
                    if ($s) {
                        $s->kelas = $r->kelas;
                        $s->tahun_akademik = $r->tahun_akademik;
                        $s->semester = $r->semester;
                        $s->status = $r->status;
                        return $s;
                    }
                    return $r;
                });

                $siswa = $riwayatPaginator;
            } else {
                $query = Siswa::with('kelas')->where('tahun_akademik', $tahunAkademik);

                if ($status === 'aktif') {
                    $query->whereIn('status', ['aktif', 'tinggal']);
                }

                if ($request->filled('search')) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('id_siswa', 'like', '%' . $search . '%');
                    });
                }

                if ($request->filled('kelas_id')) {
                    $query->where('kelas_id', $kelasId);
                }

                if ($semester && $semester !== 'semua') {
                    $query->where(function ($q) use ($semester) {
                        $q->where('semester', $semester)->orWhere('semester', 'Semua');
                    });
                }

                $siswa = $query->orderBy('nama')->paginate(10)->withQueryString();
            }
        }

        // Proteksi: jika halaman saat ini melebihi total halaman yang tersedia (misal berpindah antar-tab),
        // otomatis arahkan kembali ke halaman 1 agar data langsung muncul tanpa harus klik Terapkan lagi.
        if ($siswa->currentPage() > $siswa->lastPage() && $siswa->lastPage() > 0) {
            return redirect(request()->fullUrlWithQuery(['page' => 1]));
        }

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('data-siswa.index', compact(
            'siswa', 'kelasList', 'tahunList', 'status',
            'countAktif', 'countLulus', 'countTotal',
            'tahunAkademik', 'semester', 'tahunDefault'
        ));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $tahunAkademikDefault = Siswa::latest()->value('tahun_akademik') ?? '2024/2025';
        $semesterDefault = 'Ganjil';
        return view('data-siswa.create', compact('kelasList', 'tahunAkademikDefault', 'semesterDefault'));
    }

    public function store(Request $request)
    {
        if ($request->has('jenis_kelamin')) {
            $jk = strtoupper(trim((string)$request->input('jenis_kelamin')));
            if ($jk === 'L' || str_contains($jk, 'LAKI')) {
                $request->merge(['jenis_kelamin' => 'Laki-laki']);
            } elseif ($jk === 'P' || str_contains($jk, 'PEREMPUAN')) {
                $request->merge(['jenis_kelamin' => 'Perempuan']);
            }
        }

        $validated = $request->validate([
            'id_siswa' => 'required|string|max:20|unique:siswa,id_siswa',
            'nama' => 'required|string|max:100',
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tahun_akademik' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $validated['status'] = 'aktif';

        $siswa = Siswa::create($validated);

        // Catat di riwayat_kelas_siswa
        RiwayatKelasSiswa::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tahun_akademik' => $siswa->tahun_akademik,
            'semester' => $siswa->semester ?? 'Ganjil',
            'status' => 'aktif',
        ]);

        return redirect()->route('data-siswa.index')->with('status', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $dataSiswa)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('data-siswa.edit', ['siswa' => $dataSiswa, 'kelasList' => $kelasList]);
    }

    public function update(Request $request, Siswa $dataSiswa)
    {
        if ($request->has('jenis_kelamin')) {
            $jk = strtoupper(trim((string)$request->input('jenis_kelamin')));
            if ($jk === 'L' || str_contains($jk, 'LAKI')) {
                $request->merge(['jenis_kelamin' => 'Laki-laki']);
            } elseif ($jk === 'P' || str_contains($jk, 'PEREMPUAN')) {
                $request->merge(['jenis_kelamin' => 'Perempuan']);
            }
        }

        $validated = $request->validate([
            'id_siswa' => ['required', 'string', 'max:20', Rule::unique('siswa', 'id_siswa')->ignore($dataSiswa->id)],
            'nama' => 'required|string|max:100',
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tahun_akademik' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'status' => 'required|in:aktif,lulus',
        ]);

        $dataSiswa->update($validated);

        // Sinkronisasi dengan riwayat_kelas_siswa
        RiwayatKelasSiswa::updateOrCreate([
            'siswa_id' => $dataSiswa->id,
            'tahun_akademik' => $dataSiswa->tahun_akademik,
            'semester' => $dataSiswa->semester ?? 'Ganjil',
        ], [
            'kelas_id' => $dataSiswa->kelas_id,
            'status' => $dataSiswa->status,
        ]);

        return redirect()->route('data-siswa.index')->with('status', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $dataSiswa)
    {
        $dataSiswa->delete();
        return redirect()->route('data-siswa.index')->with('status', 'Siswa berhasil dihapus.');
    }

    public function destroyAll()
    {
        DB::transaction(function () {
            RiwayatKelasSiswa::query()->delete();
            Presensi::query()->delete();
            Siswa::query()->delete();
        });

        return redirect()->route('data-siswa.index')->with('status', 'Seluruh data siswa berhasil dihapus.');
    }

    public function importForm()
    {
        $tahunAkademikDefault = Siswa::latest()->value('tahun_akademik') ?? '2024/2025';
        return view('data-siswa.import', compact('tahunAkademikDefault'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls',
            'tahun_akademik' => 'nullable|string|max:20',
            'semester' => 'nullable|in:Ganjil,Genap',
        ]);

        $import = new SiswaImport($request->tahun_akademik, $request->semester ?? 'Ganjil');
        Excel::import($import, $request->file('file'));

        if ($import->inserted === 0 && $import->updated === 0) {
            return redirect()->back()->withErrors([
                'file' => 'Tidak ada data siswa yang berhasil diimpor. Pastikan format kolom (NIS, Nama, Kelas dan Jenis Kelamin) sesuai dan nama kelas sudah terdaftar.',
            ]);
        }

        $message = "Import selesai: {$import->inserted} siswa ditambahkan, {$import->updated} siswa diperbarui";
        if ($import->skipped > 0) {
            $message .= ", {$import->skipped} baris dilewati";
        }
        $message .= '.';

        return redirect()->route('data-siswa.index')->with('status', $message);
    }

    public function naikKelasForm(Request $request)
    {
        // 1. Tentukan tahun asal kenaikan kelas
        $activeYearCounts = Siswa::where('status', 'aktif')
            ->select('tahun_akademik', DB::raw('count(*) as total'))
            ->groupBy('tahun_akademik')
            ->orderBy('tahun_akademik', 'asc')
            ->pluck('total', 'tahun_akademik')
            ->toArray();

        $currentTahun = $request->query('tahun_asal');
        if (!$currentTahun) {
            if (!empty($activeYearCounts)) {
                $currentTahun = array_key_first($activeYearCounts);
            } else {
                $currentTahun = Siswa::latest()->value('tahun_akademik') ?? '2024/2025';
            }
        }

        $suggestedTahun = $request->query('tahun_akademik_baru') ?: $this->suggestNextTahunAkademik($currentTahun);
        $suggestedSemester = $request->query('semester') ?: 'Ganjil';

        $sudahNaikCount = 0;
        if (isset($activeYearCounts[$suggestedTahun])) {
            $sudahNaikCount = $activeYearCounts[$suggestedTahun];
        }

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $siswaByKelas = [];
        foreach ($kelasList as $kelas) {
            $siswaList = Siswa::where('kelas_id', $kelas->id)
                ->where('status', 'aktif')
                ->where('tahun_akademik', $currentTahun)
                ->orderBy('nama')
                ->get();

            if ($siswaList->isNotEmpty()) {
                $nextKelas = $this->determineNextKelasName($kelas->nama_kelas);
                $isKelas10 = (bool) preg_match('/^(kelas\s+)?(x|10)\b/i', $kelas->nama_kelas);

                $siswaByKelas[] = [
                    'kelas' => $kelas,
                    'next_kelas' => $nextKelas,
                    'is_kelas_10' => $isKelas10,
                    'siswa' => $siswaList,
                ];
            }
        }

        // Pilihan kelas tujuan untuk kelas 10 (Hanya kelas 11 yang terdaftar di Data Kelas)
        $pilihanKelas11 = Kelas::where(function($q) {
            $q->where('nama_kelas', 'like', 'XI %')
              ->orWhere('nama_kelas', 'like', '11 %')
              ->orWhere('nama_kelas', 'like', 'Kelas XI%');
        })
        ->orderBy('nama_kelas')
        ->pluck('nama_kelas')
        ->unique()
        ->values()
        ->all();

        return view('data-siswa.naik-kelas', compact(
            'siswaByKelas',
            'currentTahun',
            'suggestedTahun',
            'suggestedSemester',
            'pilihanKelas11',
            'sudahNaikCount'
        ));
    }

    public function prosesNaikKelas(Request $request)
    {
        $request->validate([
            'tahun_akademik_baru' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'siswa_naik' => 'nullable|array',
            'siswa_naik_json' => 'nullable|string',
            'siswa_target_kelas_json' => 'nullable|string',
            'action_kelas_id' => 'nullable|integer',
        ]);

        $tahunBaru = trim($request->tahun_akademik_baru);
        $semesterBaru = $request->semester ?? 'Ganjil';

        // 1. Tangani daftar ID siswa naik (prioritas JSON agar tidak terpotong batasan max_input_vars server)
        $siswaNaikIds = [];
        if ($request->filled('siswa_naik_json')) {
            $siswaNaikIds = json_decode($request->siswa_naik_json, true) ?? [];
        } elseif ($request->has('siswa_naik')) {
            $siswaNaikIds = collect($request->siswa_naik ?? [])->map(fn($id) => (int)$id)->all();
        }

        // 2. Tangani mapping target kelas custom per siswa
        $siswaTargetKelas = [];
        if ($request->filled('siswa_target_kelas_json')) {
            $siswaTargetKelas = json_decode($request->siswa_target_kelas_json, true) ?? [];
        } elseif ($request->has('siswa_target_kelas')) {
            $siswaTargetKelas = $request->siswa_target_kelas ?? [];
        }

        $actionKelasId = $request->filled('action_kelas_id') ? (int)$request->action_kelas_id : null;

        $currentTahun = $request->tahun_akademik_asal;
        if (!$currentTahun) {
            $activeYearCounts = Siswa::where('status', 'aktif')
                ->select('tahun_akademik', DB::raw('count(*) as total'))
                ->groupBy('tahun_akademik')
                ->orderBy('tahun_akademik', 'asc')
                ->pluck('total', 'tahun_akademik')
                ->toArray();
            $currentTahun = !empty($activeYearCounts) ? array_key_first($activeYearCounts) : '2024/2025';
        }

        // 3. Validasi Backend untuk Kelas 10:
        // Jika proses seluruh kelas, pastikan SEMUA kelas 10 yang memiliki siswa aktif sudah ditentukan kelas tujuannya
        if (!$actionKelasId) {
            $allKelas10 = Kelas::where(function($q) {
                $q->where('nama_kelas', 'like', 'X %')
                  ->orWhere('nama_kelas', 'like', '10 %')
                  ->orWhere('nama_kelas', 'like', 'Kelas X%');
            })->whereHas('siswa', function($q) use ($currentTahun) {
                $q->where('status', 'aktif')
                  ->where('tahun_akademik', $currentTahun);
            })->get();

            $unassignedKelas10 = [];
            foreach ($allKelas10 as $k10) {
                $target = $request->input("target_kelas.{$k10->id}");
                if ($target === '__custom__') {
                    $target = trim($request->input("target_kelas_custom.{$k10->id}"));
                }
                if (empty($target)) {
                    $unassignedKelas10[] = $k10->nama_kelas;
                }
            }

            if (!empty($unassignedKelas10)) {
                return redirect()->back()->withErrors([
                    'target_kelas' => 'Kenaikan kelas tidak dapat diproses karena kelas tujuan untuk: ' . implode(', ', $unassignedKelas10) . ' belum dipilih. Harap tentukan "Naik ke kelas" terlebih dahulu.'
                ])->withInput();
            }
        }

        $countNaik = 0;
        $countLulus = 0;
        $countTinggal = 0;

        // KASUS 1: Tombol [Naik Kelas] pada Card Kelas Tertentu diklik (misal Kelas 10)
        if ($actionKelasId) {
            $currentKelas = Kelas::findOrFail($actionKelasId);
            $isKelas10 = (bool) preg_match('/^(kelas\s+)?(x|10)\b/i', $currentKelas->nama_kelas);

            $siswaInKelas = Siswa::where('kelas_id', $actionKelasId)
                ->where('status', 'aktif')
                ->where('tahun_akademik', $currentTahun)
                ->get();

            $siswaNaikInThisClass = $siswaInKelas->whereIn('id', $siswaNaikIds);

            if ($siswaNaikInThisClass->isEmpty()) {
                return redirect()->back()->withErrors([
                    'siswa_naik' => "Tidak ada siswa yang dicentang di kelas {$currentKelas->nama_kelas}."
                ]);
            }

            $classTargetChoice = $request->input("target_kelas.{$actionKelasId}");
            if ($classTargetChoice === '__custom__') {
                $classTargetChoice = trim($request->input("target_kelas_custom.{$actionKelasId}"));
            }

            $namaKelasTujuanUtama = '';

            DB::transaction(function () use ($siswaNaikInThisClass, $currentKelas, $classTargetChoice, $siswaTargetKelas, $actionKelasId, $tahunBaru, $semesterBaru, $currentTahun, $isKelas10, &$countNaik, &$namaKelasTujuanUtama) {
                foreach ($siswaNaikInThisClass as $s) {
                    $sTahunLama = $s->tahun_akademik ?? $currentTahun;
                    $sSemesterLama = $s->semester ?? 'Ganjil';

                    $targetName = null;
                    if ($isKelas10 && !empty($siswaTargetKelas[$s->id])) {
                        $targetName = trim($siswaTargetKelas[$s->id]);
                    }
                    if (!$targetName) {
                        $targetName = $classTargetChoice;
                    }
                    if (!$targetName) {
                        $targetName = $this->determineNextKelasName($currentKelas->nama_kelas);
                    }

                    if (!$namaKelasTujuanUtama) {
                        $namaKelasTujuanUtama = $targetName;
                    }

                    // 1. Simpan riwayat lama jika belum ada
                    RiwayatKelasSiswa::updateOrCreate([
                        'siswa_id' => $s->id,
                        'tahun_akademik' => $sTahunLama,
                        'semester' => $sSemesterLama,
                    ], [
                        'kelas_id' => $s->kelas_id,
                        'status' => 'aktif',
                    ]);

                    // 2. Dapatkan atau buat kelas baru
                    $jurusan = $this->determineJurusanFromClassName($targetName, $currentKelas->jurusan);
                    $targetKelas = Kelas::firstOrCreate(
                        ['nama_kelas' => $targetName],
                        ['jurusan' => $jurusan]
                    );

                    // 3. Simpan riwayat baru
                    RiwayatKelasSiswa::updateOrCreate([
                        'siswa_id' => $s->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                    ], [
                        'kelas_id' => $targetKelas->id,
                        'status' => 'aktif',
                    ]);

                    // 4. Update siswa
                    $s->update([
                        'kelas_id' => $targetKelas->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                        'status' => 'aktif',
                    ]);

                    $countNaik++;
                }
            });

            $pesan = "Berhasil menaikkan {$countNaik} siswa {$currentKelas->nama_kelas} ke {$namaKelasTujuanUtama} untuk Tahun Akademik {$tahunBaru} (Semester {$semesterBaru})! Siswa lain yang belum dicentang tetap berada di {$currentKelas->nama_kelas} dan dapat diproses ke rombel/jurusan lain.";

            return redirect()->route('data-siswa.naik-kelas', [
                'tahun_akademik_baru' => $tahunBaru,
                'semester' => $semesterBaru,
                'tahun_asal' => $currentTahun,
            ])->with('status', $pesan);
        }

        // KASUS 2: Klik tombol Proses Kenaikan Kelas Global di Bawah (Semua Kelas)
        DB::transaction(function () use ($request, $tahunBaru, $semesterBaru, $siswaNaikIds, $siswaTargetKelas, $currentTahun, &$countNaik, &$countLulus, &$countTinggal) {
            $siswaAktif = Siswa::with('kelas')
                ->where('status', 'aktif')
                ->where('tahun_akademik', $currentTahun)
                ->get();

            foreach ($siswaAktif as $s) {
                $currentKelas = $s->kelas;
                if (!$currentKelas) {
                    continue;
                }

                $sTahunLama = $s->tahun_akademik ?? $currentTahun;
                $sSemesterLama = $s->semester ?? 'Ganjil';
                $isKelas10 = (bool) preg_match('/^(kelas\s+)?(x|10)\b/i', $currentKelas->nama_kelas);
                $isLulus = in_array($s->id, $siswaNaikIds) && $this->determineNextKelasName($currentKelas->nama_kelas) === 'LULUS';

                // 1. Simpan/pastikan riwayat di tahun akademik lama tetap tersimpan utuh sebagai siswa aktif
                RiwayatKelasSiswa::updateOrCreate([
                    'siswa_id' => $s->id,
                    'tahun_akademik' => $sTahunLama,
                    'semester' => $sSemesterLama,
                ], [
                    'kelas_id' => $s->kelas_id,
                    'status' => 'aktif',
                ]);

                // 2. Jika siswa TIDAK dicentang (tinggal kelas)
                if (!in_array($s->id, $siswaNaikIds)) {
                    $s->update([
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                        'status' => 'aktif',
                    ]);

                    RiwayatKelasSiswa::updateOrCreate([
                        'siswa_id' => $s->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                    ], [
                        'kelas_id' => $s->kelas_id,
                        'status' => 'tinggal',
                    ]);

                    $countTinggal++;
                    continue;
                }

                $nextNamaKelas = $this->determineNextKelasName($currentKelas->nama_kelas);

                // 3. Jika LULUS (dari jenjang kelas 12)
                if ($nextNamaKelas === 'LULUS') {
                    // Update data siswa ke status lulus untuk tahun ajaran baru
                    $s->update([
                        'status' => 'lulus',
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                    ]);

                    RiwayatKelasSiswa::updateOrCreate([
                        'siswa_id' => $s->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                    ], [
                        'kelas_id' => $s->kelas_id,
                        'status' => 'lulus',
                    ]);

                    $countLulus++;
                } else {
                    // 4. Jika NAIK KELAS (X -> XI, atau XI -> XII)
                    $targetNamaKelas = null;

                    if ($isKelas10) {
                        if (!empty($siswaTargetKelas[$s->id])) {
                            $targetNamaKelas = trim($siswaTargetKelas[$s->id]);
                        }
                        if (!$targetNamaKelas) {
                            $chosenClass = $request->input("target_kelas.{$currentKelas->id}");
                            if ($chosenClass === '__custom__') {
                                $targetNamaKelas = trim($request->input("target_kelas_custom.{$currentKelas->id}"));
                            } else {
                                $targetNamaKelas = trim($chosenClass);
                            }
                        }
                    }

                    if (!$targetNamaKelas) {
                        $targetNamaKelas = $nextNamaKelas;
                    }

                    $jurusan = $this->determineJurusanFromClassName($targetNamaKelas, $currentKelas->jurusan);

                    $targetKelas = Kelas::firstOrCreate(
                        ['nama_kelas' => $targetNamaKelas],
                        ['jurusan' => $jurusan]
                    );

                    // Catat riwayat di tahun akademik & semester baru
                    RiwayatKelasSiswa::updateOrCreate([
                        'siswa_id' => $s->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                    ], [
                        'kelas_id' => $targetKelas->id,
                        'status' => 'aktif',
                    ]);

                    // Update data siswa ke kelas baru & tahun akademik baru
                    $s->update([
                        'kelas_id' => $targetKelas->id,
                        'tahun_akademik' => $tahunBaru,
                        'semester' => $semesterBaru,
                        'status' => 'aktif',
                    ]);

                    $countNaik++;
                }
            }
        });

        $pesan = "Proses kenaikan kelas berhasil! {$countNaik} siswa naik kelas, {$countLulus} siswa lulus";
        if ($countTinggal > 0) {
            $pesan .= ", dan {$countTinggal} siswa tinggal kelas";
        }
        $pesan .= " untuk Tahun Akademik {$tahunBaru} (Semester {$semesterBaru}). Riwayat tahun sebelumnya tetap tersimpan dan dapat dilihat kapan saja.";

        return redirect()->route('data-siswa.index', [
            'tahun_akademik' => $tahunBaru,
            'semester' => $semesterBaru,
        ])->with('status', $pesan);
    }

    public function gantiSemester(Request $request)
    {
        $request->validate([
            'tahun_akademik' => 'required|string|max:20',
            'semester_baru' => 'required|in:Ganjil,Genap',
        ]);

        $tahun = trim($request->tahun_akademik);
        $semesterBaru = $request->semester_baru;

        $countUpdated = 0;

        DB::transaction(function () use ($tahun, $semesterBaru, &$countUpdated) {
            $siswaAktif = Siswa::where('status', 'aktif')->get();

            foreach ($siswaAktif as $s) {
                $semLama = $s->semester ?: 'Ganjil';
                $thnLama = $s->tahun_akademik ?: $tahun;

                // 1. Simpan riwayat semester sebelumnya jika belum ada
                RiwayatKelasSiswa::updateOrCreate([
                    'siswa_id' => $s->id,
                    'tahun_akademik' => $thnLama,
                    'semester' => $semLama,
                ], [
                    'kelas_id' => $s->kelas_id,
                    'status' => 'aktif',
                ]);

                // 2. Update data siswa ke semester baru (kelas_id TETAP sama, tidak naik kelas)
                $s->update([
                    'tahun_akademik' => $tahun,
                    'semester' => $semesterBaru,
                    'status' => 'aktif',
                ]);

                // 3. Catat riwayat di semester baru dengan kelas yang sama
                RiwayatKelasSiswa::updateOrCreate([
                    'siswa_id' => $s->id,
                    'tahun_akademik' => $tahun,
                    'semester' => $semesterBaru,
                ], [
                    'kelas_id' => $s->kelas_id,
                    'status' => 'aktif',
                ]);

                $countUpdated++;
            }
        });

        $pesan = "Pergantian semester berhasil! {$countUpdated} siswa aktif kini berada di Semester {$semesterBaru} ({$tahun}). Tingkat kelas dan rombel siswa tetap sama tanpa kenaikan kelas.";

        return redirect()->route('data-siswa.index', [
            'tahun_akademik' => $tahun,
            'semester' => $semesterBaru,
        ])->with('status', $pesan);
    }

    private function determineJurusanFromClassName($namaKelas, $defaultJurusan = 'Umum')
    {
        $upper = strtoupper(trim($namaKelas));
        if (str_contains($upper, 'RPL')) {
            return 'Rekayasa Perangkat Lunak';
        }
        if (str_contains($upper, 'PG') || str_contains($upper, 'GIM') || str_contains($upper, 'GAME')) {
            return 'Pengembangan Gim';
        }
        if (str_contains($upper, 'TSM') || str_contains($upper, 'SEPEDA MOTOR')) {
            return 'Teknik Sepeda Motor';
        }
        if (str_contains($upper, 'TOT') || str_contains($upper, 'OTOTRONIK')) {
            return 'Teknik Ototronik';
        }
        if (str_contains($upper, 'PPLG')) {
            return 'Pengembangan Perangkat Lunak dan Gim';
        }
        if (str_contains($upper, 'TO') || str_contains($upper, 'OTOMOTIF')) {
            return 'Teknik Otomotif';
        }
        if (str_contains($upper, 'TKJ')) {
            return 'Teknik Komputer dan Jaringan';
        }
        if (str_contains($upper, 'DKV')) {
            return 'Desain Komunikasi Visual';
        }

        return $defaultJurusan ?: 'Umum';
    }

    private function determineNextKelasName($name)
    {
        $trimmed = trim($name);

        if (preg_match('/^(kelas\s+)?(xii|12)\b/i', $trimmed)) {
            return 'LULUS';
        }

        if (preg_match('/^(kelas\s+)?xi\b/i', $trimmed)) {
            return preg_replace('/^(kelas\s+)?xi\b/i', '${1}XII', $trimmed);
        }
        if (preg_match('/^(kelas\s+)?11\b/i', $trimmed)) {
            return preg_replace('/^(kelas\s+)?11\b/i', '${1}12', $trimmed);
        }

        if (preg_match('/^(kelas\s+)?x\b/i', $trimmed)) {
            return preg_replace('/^(kelas\s+)?x\b/i', '${1}XI', $trimmed);
        }
        if (preg_match('/^(kelas\s+)?10\b/i', $trimmed)) {
            return preg_replace('/^(kelas\s+)?10\b/i', '${1}11', $trimmed);
        }

        return $trimmed;
    }

    private function suggestNextTahunAkademik($current)
    {
        if (preg_match('/^(\d{4})\/(\d{4})$/', trim($current), $m)) {
            $y1 = (int)$m[1] + 1;
            $y2 = (int)$m[2] + 1;
            return "{$y1}/{$y2}";
        }
        if (preg_match('/^(\d{4})-(\d{4})$/', trim($current), $m)) {
            $y1 = (int)$m[1] + 1;
            $y2 = (int)$m[2] + 1;
            return "{$y1}-{$y2}";
        }
        return date('Y') . '/' . (date('Y') + 1);
    }

    private function getPreviousTahunAkademik($tahunBaru)
    {
        if (preg_match('/^(\d{4})\/(\d{4})$/', trim($tahunBaru), $m)) {
            $y1 = (int)$m[1] - 1;
            $y2 = (int)$m[2] - 1;
            return "{$y1}/{$y2}";
        }
        if (preg_match('/^(\d{4})-(\d{4})$/', trim($tahunBaru), $m)) {
            $y1 = (int)$m[1] - 1;
            $y2 = (int)$m[2] - 1;
            return "{$y1}-{$y2}";
        }
        return '2024/2025';
    }
}
