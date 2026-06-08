<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class LaporanController extends Controller
{
    public function index()
    {
        $a = Mahasiswa::where('alamat','SURAKARTA')->get();

        $b = Mahasiswa::where('kd_prodi','02')->get();

        $c = Mahasiswa::where('nama','like','%SRI%')->get();

        $d = Mahasiswa::where('nama','like','%SRI%')
                ->where('alamat','SURAKARTA')
                ->get();

        $e = Mahasiswa::with('prodi')
                ->where('alamat','SUKOHARJO')
                ->get();

        $f = Mahasiswa::with('prodi')
                ->whereHas('prodi', function($q){
                    $q->where('nama_prodi','TEKNIK INFORMATIKA');
                })->get();

        $g = Mahasiswa::with('prodi')
                ->where('nama','like','%SRI%')
                ->get();

        $h = Mahasiswa::with('prodi')
                ->where('nama','like','%SRI%')
                ->whereHas('prodi', function($q){
                    $q->where('nama_prodi','TEKNIK KOMPUTER');
                })->get();

        return view('laporan.index', compact(
            'a','b','c','d','e','f','g','h'
        ));
    }
}