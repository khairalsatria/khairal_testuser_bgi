@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')

<h2>Tambah Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

    <label>NIM <span style="color:red">*</span></label>
    <input type="text" name="nim" maxlength="9" value="{{ old('nim') }}" placeholder="maks 9 karakter" autofocus>
    @error('nim') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Nama <span style="color:red">*</span></label>
    <input type="text" name="nama" maxlength="25" value="{{ old('nama') }}">
    @error('nama') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="30" value="{{ old('alamat') }}">
    @error('alamat') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Program Studi</label>
    <select name="kd_prodi">
        <option value="">-- Pilih Prodi --</option>
        @foreach($prodis as $prodi)
        <option value="{{ $prodi->kd_prodi }}" {{ old('kd_prodi') == $prodi->kd_prodi ? 'selected' : '' }}>
            {{ $prodi->kd_prodi }} - {{ $prodi->nama_prodi }}
        </option>
        @endforeach
    </select>
    @error('kd_prodi') <div class="error-msg">{{ $message }}</div> @enderror

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

@endsection
