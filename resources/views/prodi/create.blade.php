@extends('layouts.app')
@section('title', 'Tambah Prodi')
@section('content')

<h2>Tambah Data Program Studi</h2>

<form action="{{ route('prodi.store') }}" method="POST">
    @csrf

    <label>Kode Prodi <span style="color:red">*</span></label>
    <input type="text" name="kd_prodi" maxlength="2" value="{{ old('kd_prodi') }}" placeholder="maks 2 karakter" autofocus>
    @error('kd_prodi') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Nama Prodi <span style="color:red">*</span></label>
    <input type="text" name="nama_prodi" maxlength="40" value="{{ old('nama_prodi') }}">
    @error('nama_prodi') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Dosen Pengampu</label>
    <select name="kd_dosen">
        <option value="">-- Pilih Dosen --</option>
        @foreach($dosens as $d)
        <option value="{{ $d->kd_dosen }}" {{ old('kd_dosen') == $d->kd_dosen ? 'selected' : '' }}>
            {{ $d->kd_dosen }} - {{ $d->nama_dosen }}
        </option>
        @endforeach
    </select>
    @error('kd_dosen') <div class="error-msg">{{ $message }}</div> @enderror

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('prodi.index') }}" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

@endsection
