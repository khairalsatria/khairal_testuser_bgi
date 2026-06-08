@extends('layouts.app')
@section('title', 'Edit Dosen')
@section('content')

<h2>Edit Data Dosen</h2>

<form action="{{ route('dosen.update', $dosen->kd_dosen) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Kode Dosen</label>
    <div class="pk-box">{{ $dosen->kd_dosen }}</div>

    <label>Nama Dosen <span style="color:red">*</span></label>
    <input type="text" name="nama_dosen" maxlength="40" value="{{ old('nama_dosen', $dosen->nama_dosen) }}" autofocus>
    @error('nama_dosen') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Alamat</label>
    <input type="text" name="alamat" maxlength="40" value="{{ old('alamat', $dosen->alamat) }}">
    @error('alamat') <div class="error-msg">{{ $message }}</div> @enderror

    <div class="form-actions">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('dosen.index') }}" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

@endsection
