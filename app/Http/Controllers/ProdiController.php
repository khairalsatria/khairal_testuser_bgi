<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Dosen;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->keyword;

    $prodis = Prodi::with('dosen')
        ->when($keyword, function ($query) use ($keyword) {

            $query->where('kd_prodi', 'like', "%{$keyword}%")
                  ->orWhere('nama_prodi', 'like', "%{$keyword}%")
                  ->orWhereHas('dosen', function ($q) use ($keyword) {
                      $q->where('nama_dosen', 'like', "%{$keyword}%");
                  });

        })->get();

    return view('prodi.index', compact('prodis'));
}

    public function create()
    {
        $dosens = Dosen::orderBy('kd_dosen')->get();
        return view('prodi.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_prodi'   => 'required|max:2|unique:prodi,kd_prodi',
            'nama_prodi' => 'required|max:40',
            'kd_dosen'   => 'nullable|exists:dosen,kd_dosen',
        ]);

        Prodi::create($request->only('kd_prodi', 'nama_prodi', 'kd_dosen'));
        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil ditambahkan!');
    }

    public function edit(string $kd_prodi)
    {
        $prodi  = Prodi::findOrFail($kd_prodi);
        $dosens = Dosen::orderBy('kd_dosen')->get();
        return view('prodi.edit', compact('prodi', 'dosens'));
    }

    public function update(Request $request, string $kd_prodi)
    {
        $request->validate([
            'nama_prodi' => 'required|max:40',
            'kd_dosen'   => 'nullable|exists:dosen,kd_dosen',
        ]);

        Prodi::findOrFail($kd_prodi)->update($request->only('nama_prodi', 'kd_dosen'));
        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil diupdate!');
    }

    public function destroy(string $kd_prodi)
    {
        Prodi::findOrFail($kd_prodi)->delete();
        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil dihapus!');
    }
}
