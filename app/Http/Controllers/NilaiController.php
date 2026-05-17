<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $nilais = Nilai::with('mahasiswa')
            ->when($search, function ($query) use ($search) {
                $query->where('mata_kuliah', 'like', "%$search%")
                    ->orWhereHas('mahasiswa', function ($q) use ($search) {
                        $q->where('nama', 'like', "%$search%")
                          ->orWhere('nim', 'like', "%$search%");
                    });
            })
            ->paginate(5);

        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::all();

        return view('nilai.create', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah' => 'required',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'mata_kuliah' => $request->mata_kuliah,
            'nilai_angka' => $request->nilai_angka,
            'klasifikasi' => $this->hitungKlasifikasi($request->nilai_angka),
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan');
    }

    public function show(Nilai $nilai)
    {
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswa = Mahasiswa::all();

        return view('nilai.edit', compact('nilai', 'mahasiswa'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah' => 'required',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        $nilai->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'mata_kuliah' => $request->mata_kuliah,
            'nilai_angka' => $request->nilai_angka,
            'klasifikasi' => $this->hitungKlasifikasi($request->nilai_angka),
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil diupdate');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Data nilai berhasil dihapus');
    }

    private function hitungKlasifikasi($nilai)
    {
        if ($nilai >= 85) {
            return 'A';
        } elseif ($nilai >= 70) {
            return 'B';
        } elseif ($nilai >= 55) {
            return 'C';
        } elseif ($nilai >= 40) {
            return 'D';
        } else {
            return 'E';
        }
    }
}