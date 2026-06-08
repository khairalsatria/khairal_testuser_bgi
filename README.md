# Technical Test - Laravel CRUD System

## Deskripsi

Project ini merupakan implementasi sistem CRUD sederhana menggunakan Laravel 12 dan MySQL untuk mengelola data:

* Mahasiswa
* Program Studi (Prodi)
* Dosen

Selain fitur CRUD, sistem juga menerapkan relasi antar tabel dan fitur pencarian data.

---

## Fitur

### Mahasiswa

* Menampilkan daftar mahasiswa
* Menambah data mahasiswa
* Mengubah data mahasiswa
* Menghapus data mahasiswa
* Pencarian berdasarkan:

  * NIM
  * Nama
  * Alamat

### Prodi

* Menampilkan daftar program studi
* Menambah data prodi
* Mengubah data prodi
* Menghapus data prodi
* Pencarian berdasarkan:

  * Kode Prodi
  * Nama Prodi
  * Nama Dosen

### Dosen

* Menampilkan daftar dosen
* Menambah data dosen
* Mengubah data dosen
* Menghapus data dosen
* Pencarian berdasarkan:

  * Kode Dosen
  * Nama Dosen
  * Alamat

---

## Struktur Database

### Tabel Mahasiswa

* nim
* nama
* alamat
* kd_prodi

### Tabel Prodi

* kd_prodi
* nama_prodi
* kd_dosen

### Tabel Dosen

* kd_dosen
* nama_dosen
* alamat

### Relasi

* Mahasiswa belongsTo Prodi
* Prodi hasMany Mahasiswa
* Prodi belongsTo Dosen
* Dosen hasMany Prodi

---

## Teknologi

* Laravel 12
* PHP 8+
* MySQL
* Bootstrap

---

## Instalasi

Clone repository:

```bash
git clone https://github.com/khairalsatria/test_bgi_khairal.git
```

Masuk ke folder project:

```bash
cd test_bgi_khairal
```

Install dependency:

```bash
composer install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`.

Jalankan migrasi:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

Akses melalui browser:

```text
http://127.0.0.1:8000
```

---

## Author

Khairal Satria
