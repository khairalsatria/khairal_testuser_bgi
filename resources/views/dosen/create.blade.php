@extends('layouts.app')
@section('title', 'Tambah Dosen')
@section('content')

<h2>Tambah Data Dosen</h2>

<form action="{{ route('dosen.store') }}" method="POST">
    @csrf

    <label>Kode Dosen <span style="color:red">*</span></label>
    <input type="text" name="kd_dosen" maxlength="6" value="{{ old('kd_dosen') }}" placeholder="maks 6 karakter" autofocus>
    @error('kd_dosen') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Nama Dosen <span style="color:red">*</span></label>
    <input type="text" name="nama_dosen" maxlength="40" value="{{ old('nama_dosen') }}">
    @error('nama_dosen') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="40" value="{{ old('alamat') }}">
    @error('alamat') <div class="error-msg">{{ $message }}</div> @enderror

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('dosen.index') }}" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

@endsection
