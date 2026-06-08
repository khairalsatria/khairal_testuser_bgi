<!DOCTYPE html>
<html>
<head>
    <title>Laporan Query</title>
</head>
<body>

<h2>A. Mahasiswa alamat SURAKARTA</h2>
<table border="1">
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Alamat</th>
</tr>

@foreach($a as $row)
<tr>
    <td>{{ $row->nim }}</td>
    <td>{{ $row->nama }}</td>
    <td>{{ $row->alamat }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>B. Mahasiswa Prodi 02</h2>
<table border="1">
@foreach($b as $row)
<tr>
    <td>{{ $row->nim }}</td>
    <td>{{ $row->nama }}</td>
    <td>{{ $row->alamat }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>C. Nama Mengandung SRI</h2>
<table border="1">
@foreach($c as $row)
<tr>
    <td>{{ $row->nim }}</td>
    <td>{{ $row->nama }}</td>
    <td>{{ $row->alamat }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>D. Nama Mengandung SRI dan Alamat SURAKARTA</h2>
<table border="1">
@foreach($d as $row)
<tr>
    <td>{{ $row->nim }}</td>
    <td>{{ $row->nama }}</td>
    <td>{{ $row->alamat }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>E. Alamat SUKOHARJO</h2>
<table border="1">
<tr>
<th>NIM</th>
<th>Nama</th>
<th>Alamat</th>
<th>Prodi</th>
</tr>

@foreach($e as $row)
<tr>
<td>{{ $row->nim }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->alamat }}</td>
<td>{{ $row->prodi->nama_prodi ?? '-' }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>F. Prodi Teknik Informatika</h2>
<table border="1">
@foreach($f as $row)
<tr>
<td>{{ $row->nim }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->alamat }}</td>
<td>{{ $row->prodi->nama_prodi ?? '-' }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>G. Nama Mengandung SRI</h2>
<table border="1">
@foreach($g as $row)
<tr>
<td>{{ $row->nim }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->alamat }}</td>
<td>{{ $row->prodi->nama_prodi ?? '-' }}</td>
</tr>
@endforeach
</table>

<hr>

<h2>H. Nama Mengandung SRI dan Teknik Komputer</h2>
<table border="1">
@foreach($h as $row)
<tr>
<td>{{ $row->nim }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->alamat }}</td>
<td>{{ $row->prodi->nama_prodi ?? '-' }}</td>
</tr>
@endforeach
</table>

</body>
</html>