@extends('layouts.app')
@section('title', 'Edit Prodi')
@section('content')

<h2>Edit Data Program Studi</h2>

<form action="{{ route('prodi.update', $prodi->kd_prodi) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Kode Prodi</label>
    <div class="pk-box">{{ $prodi->kd_prodi }}</div>

    <label>Nama Prodi <span style="color:red">*</span></label>
    <input type="text" name="nama_prodi" maxlength="40" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" autofocus>
    @error('nama_prodi') <div class="error-msg">{{ $message }}</div> @enderror

    <label>Dosen Pengampu</label>
    <select name="kd_dosen">
        <option value="">-- Pilih Dosen --</option>
        @foreach($dosens as $d)
        <option value="{{ $d->kd_dosen }}"
            {{ old('kd_dosen', $prodi->kd_dosen) == $d->kd_dosen ? 'selected' : '' }}>
            {{ $d->kd_dosen }} - {{ $d->nama_dosen }}
        </option>
        @endforeach
    </select>
    @error('kd_dosen') <div class="error-msg">{{ $message }}</div> @enderror

    <div class="form-actions">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('prodi.index') }}" class="btn btn-secondary" style="margin-left:8px">Batal</a>
    </div>
</form>

@endsection
