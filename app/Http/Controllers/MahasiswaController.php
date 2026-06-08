<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->keyword;

    $mahasiswa = Mahasiswa::with('prodi')
    ->when($keyword, function ($query) use ($keyword) {

        $query->where('nim','like',"%$keyword%")
              ->orWhere('nama','like',"%$keyword%")
              ->orWhere('alamat','like',"%$keyword%")
              ->orWhereHas('prodi', function($q) use ($keyword){
                    $q->where('nama_prodi','like',"%$keyword%");
              });

    })
    ->get();

    return view('mahasiswa.index', compact('mahasiswa'));
}

    public function create()
    {
        $prodis = Prodi::orderBy('kd_prodi')->get();
        return view('mahasiswa.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'      => 'required|max:9|unique:mahasiswa,nim',
            'nama'     => 'required|max:25',
            'alamat'   => 'nullable|max:30',
            'kd_prodi' => 'nullable|exists:prodi,kd_prodi',
        ]);

        Mahasiswa::create($request->only('nim','nama','alamat','kd_prodi'));
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(string $nim)
    {
        $mhs    = Mahasiswa::findOrFail($nim);
        $prodis = Prodi::orderBy('kd_prodi')->get();
        return view('mahasiswa.edit', compact('mhs', 'prodis'));
    }

    public function update(Request $request, string $nim)
    {
        $request->validate([
            'nama'     => 'required|max:25',
            'alamat'   => 'nullable|max:30',
            'kd_prodi' => 'nullable|exists:prodi,kd_prodi',
        ]);

        Mahasiswa::findOrFail($nim)->update($request->only('nama','alamat','kd_prodi'));
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy(string $nim)
    {
        Mahasiswa::findOrFail($nim)->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
    }
}
