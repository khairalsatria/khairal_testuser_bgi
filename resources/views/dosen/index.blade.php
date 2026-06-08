@extends('layouts.app')
@section('title', 'Daftar Dosen')
@section('content')

<h2>Daftar Dosen</h2>

<div class="mb-3">
    <a href="{{ route('dosen.create') }}" class="btn btn-success">+ Tambah Dosen</a>
</div>

<form action="{{ route('dosen.index') }}" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari Kode Dosen / Nama / Alamat"
            value="{{ request('keyword') }}"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('dosen.index') }}"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Kode Dosen</th>
            <th>Nama Dosen</th>
            <th>Alamat</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dosens as $d)
        <tr>
            <td>{{ $d->kd_dosen }}</td>
            <td>{{ $d->nama_dosen }}</td>
            <td>{{ $d->alamat }}</td>
            <td>
                <a href="{{ route('dosen.edit', $d->kd_dosen) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('dosen.destroy', $d->kd_dosen) }}" method="POST"
                      style="display:inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align:center;padding:20px;color:#999">Belum ada data dosen</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
