<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_kelas', 'like', '%' . $request->search . '%')
                  ->orWhere('jurusan', 'like', '%' . $request->search . '%');
            });
        }

        $kelas = $query->orderBy('nama_kelas')->paginate(10)->withQueryString();

        return view('data-kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('data-kelas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'jurusan' => 'required|string|max:100',
        ]);

        Kelas::create($validated);

        return redirect()->route('data-kelas.index')->with('status', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $dataKela)
    {
        return view('data-kelas.edit', ['kelas' => $dataKela]);
    }

    public function update(Request $request, Kelas $dataKela)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama_kelas')->ignore($dataKela->id)],
            'jurusan' => 'required|string|max:100',
        ]);

        $dataKela->update($validated);

        return redirect()->route('data-kelas.index')->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $dataKela)
    {
        if ($dataKela->siswa()->exists()) {
            return back()->with('error', 'Kelas tidak bisa dihapus karena masih memiliki data siswa.');
        }

        $dataKela->delete();

        return redirect()->route('data-kelas.index')->with('status', 'Kelas berhasil dihapus.');
    }
}