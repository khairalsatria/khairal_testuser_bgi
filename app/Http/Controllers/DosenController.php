<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->keyword;

    $dosens = Dosen::when($keyword, function ($query) use ($keyword) {
        $query->where('kd_dosen', 'like', "%{$keyword}%")
              ->orWhere('nama_dosen', 'like', "%{$keyword}%")
              ->orWhere('alamat', 'like', "%{$keyword}%");
    })->get();

    return view('dosen.index', compact('dosens'));
}

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_dosen'   => 'required|max:6|unique:dosen,kd_dosen',
            'nama_dosen' => 'required|max:40',
            'alamat'     => 'nullable|max:40',
        ]);

        Dosen::create($request->only('kd_dosen', 'nama_dosen', 'alamat'));
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan!');
    }

    public function edit(string $kd_dosen)
    {
        $dosen = Dosen::findOrFail($kd_dosen);
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, string $kd_dosen)
    {
        $request->validate([
            'nama_dosen' => 'required|max:40',
            'alamat'     => 'nullable|max:40',
        ]);

        Dosen::findOrFail($kd_dosen)->update($request->only('nama_dosen', 'alamat'));
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diupdate!');
    }

    public function destroy(string $kd_dosen)
    {
        Dosen::findOrFail($kd_dosen)->delete();
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus!');
    }
}
