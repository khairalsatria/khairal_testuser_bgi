@extends('layouts.app')
@section('title', 'Daftar Prodi')
@section('content')

<h2>Daftar Program Studi</h2>

<div class="mb-3">
    <a href="{{ route('prodi.create') }}" class="btn btn-success">+ Tambah Prodi</a>
</div>

<form action="{{ route('prodi.index') }}" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari Kode Prodi / Nama Prodi / Nama Dosen"
            value="{{ request('keyword') }}"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('prodi.index') }}"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th>Kode Dosen</th>
            <th>Nama Dosen</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($prodis as $p)
        <tr>
            <td>{{ $p->kd_prodi }}</td>
            <td>{{ $p->nama_prodi }}</td>
            <td>{{ $p->kd_dosen }}</td>
            <td>{{ $p->dosen->nama_dosen ?? '-' }}</td>
            <td>
                <a href="{{ route('prodi.edit', $p->kd_prodi) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('prodi.destroy', $p->kd_prodi) }}" method="POST"
                      style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;padding:20px;color:#999">Belum ada data prodi</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
