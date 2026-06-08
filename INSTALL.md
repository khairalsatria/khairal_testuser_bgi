# 🚀 CARA INSTALL - Tugas Laravel 12

## Langkah 1 — Install Composer (kalau belum ada)

### Windows:
Download dan jalankan installer dari: https://getcomposer.org/Composer-Setup.exe
Setelah install, restart terminal/CMD.

### Cek berhasil:
```
composer --version
```

---

## Langkah 2 — Install PHP (kalau belum ada)

Cara termudah: **install XAMPP** dari https://www.apachefriends.org
XAMPP sudah include PHP + MySQL sekaligus.

Pastikan PHP ada di PATH. Cek dengan:
```
php --version
```

---

## Langkah 3 — Extract & Setup Project

1. Extract folder `tugas` ini ke mana saja (misal: `C:\laravel\tugas`)
2. Buka terminal/CMD, masuk ke folder project:
```bash
cd C:\laravel\tugas
```

3. Install semua dependencies:
```bash
composer install
```

4. Generate app key:
```bash
php artisan key:generate
```

---

## Langkah 4 — Setup Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru dengan nama: **tugas**
3. Edit file `.env` jika perlu sesuaikan password MySQL:
```
DB_DATABASE=tugas
DB_USERNAME=root
DB_PASSWORD=        ← isi password MySQL kamu (kosong jika tidak ada)
```

4. Jalankan migration + seeder:
```bash
php artisan migrate
php artisan db:seed
```

---

## Langkah 5 — Jalankan Server

```bash
php artisan serve
```

Buka browser: **http://localhost:8000** ✅

---

## Troubleshooting

**Error: SQLSTATE[HY000] [1045] Access denied**
→ Cek DB_USERNAME dan DB_PASSWORD di file `.env`

**Error: Class not found**
→ Jalankan: `composer dump-autoload`

**Error: No application encryption key**
→ Jalankan: `php artisan key:generate`

**Halaman blank / error 500**
→ Cek file `storage/logs/laravel.log` untuk detail error
→ Pastikan folder `storage` dan `bootstrap/cache` bisa ditulis:
   - Windows: biasanya otomatis OK
   - Linux/Mac: `chmod -R 775 storage bootstrap/cache`

---

## SQL Query Soal a-j (jalankan di phpMyAdmin)

```sql
-- a. Mahasiswa beralamat SURAKARTA
SELECT nim, nama, alamat FROM mahasiswa WHERE alamat = 'SURAKARTA';

-- b. Mahasiswa prodi = 02
SELECT nim, nama, alamat FROM mahasiswa WHERE kd_prodi = '02';

-- c. Nama mengandung SRI
SELECT nim, nama, alamat FROM mahasiswa WHERE nama LIKE '%SRI%';

-- d. Nama mengandung SRI DAN alamat SURAKARTA
SELECT nim, nama, alamat FROM mahasiswa WHERE nama LIKE '%SRI%' AND alamat = 'SURAKARTA';

-- e. Alamat SUKOHARJO + join prodi
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi
FROM mahasiswa m JOIN prodi p ON m.kd_prodi = p.kd_prodi
WHERE m.alamat = 'SUKOHARJO';

-- f. NAMA_PRODI = TEKNIK INFORMATIKA
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi
FROM mahasiswa m JOIN prodi p ON m.kd_prodi = p.kd_prodi
WHERE p.nama_prodi = 'TEKNIK INFORMATIKA';

-- g. Nama mengandung SRI + join prodi
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi
FROM mahasiswa m JOIN prodi p ON m.kd_prodi = p.kd_prodi
WHERE m.nama LIKE '%SRI%';

-- h. Nama mengandung SRI DAN NAMA_PRODI = TEKNIK KOMPUTER
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi
FROM mahasiswa m JOIN prodi p ON m.kd_prodi = p.kd_prodi
WHERE m.nama LIKE '%SRI%' AND p.nama_prodi = 'TEKNIK KOMPUTER';

-- i. Alamat SURAKARTA + join prodi + dosen
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi, p.kd_dosen, d.nama_dosen
FROM mahasiswa m
JOIN prodi p ON m.kd_prodi = p.kd_prodi
JOIN dosen d ON p.kd_dosen = d.kd_dosen
WHERE m.alamat = 'SURAKARTA';

-- j. Nama mengandung SRI DAN NAMA_PRODI = TEKNIK KOMPUTER + join 3 tabel
SELECT m.nim, m.nama, m.alamat, m.kd_prodi, p.nama_prodi, p.kd_dosen, d.nama_dosen
FROM mahasiswa m
JOIN prodi p ON m.kd_prodi = p.kd_prodi
JOIN dosen d ON p.kd_dosen = d.kd_dosen
WHERE m.nama LIKE '%SRI%' AND p.nama_prodi = 'TEKNIK KOMPUTER';
```
