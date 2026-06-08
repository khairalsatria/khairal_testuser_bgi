@extends('layouts.app')
@section('title', 'Daftar Mahasiswa')
@section('content')

<h2>Daftar Mahasiswa</h2>

<div class="mb-3">
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">+ Tambah Mahasiswa</a>
</div>

<form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari NIM / Nama / Alamat"
            value="{{ request('keyword') }}"
        >

        <button class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('mahasiswa.index') }}"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kode Prodi</th>
            <th>Nama Prodi</th>
            <th style="width:140px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mahasiswa as $mhs)
        <tr>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->alamat }}</td>
            <td>{{ $mhs->kd_prodi }}</td>
            <td>{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $mhs->nim) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('mahasiswa.destroy', $mhs->nim) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;padding:20px;color:#999">Belum ada data mahasiswa</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
