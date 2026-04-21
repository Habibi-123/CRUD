# Muhammad Nur Habibi (240180060)

## NAMA PROJECT

CRUD Data Mahasiswa Kos

---

## DESKRIPSI PROJECT

Project ini merupakan aplikasi CRUD (Create, Read, Update, Delete) sederhana menggunakan Laravel untuk mengelola data mahasiswa yang tinggal di kos.

Dalam aplikasi ini, pengguna dapat:

* Menambahkan data mahasiswa
* Mengedit data mahasiswa
* Menghapus data mahasiswa
* Menampilkan data mahasiswa

Data yang digunakan:

* Nama
* NIM
* Domisili

---

## TEKNOLOGI YANG DIGUNAKAN

* Laravel
* PHP
* SQLite (Database)
* HTML (tanpa CSS / sederhana)
* XAMPP / CLI PHP Server

---

## CARA MENJALANKAN PROJECT

### 1. Pastikan sudah terinstall:

* PHP
* Composer

---

### 2. Masuk ke folder project

```bash id="y2udjd"
cd C:\xampp\htdocs\CRUD
```

---

### 3. Install dependency

```bash id="p6ew2r"
composer install
```

---

### 4. Copy file environment

```bash id="u91y1p"
cp .env.example .env
```

---

### 5. Generate key

```bash id="k6m7g6"
php artisan key:generate
```

---

### 6. Siapkan database SQLite

Buat file:

```id="91ey7y"
database/database.sqlite
```

Lalu pastikan di file `.env`:

```id="v9kq7w"
DB_CONNECTION=sqlite
```

---

### 7. Jalankan migrasi

```bash id="zj0q9y"
php artisan migrate
```

---

### 8. Jalankan server

```bash id="z2l9lx"
php artisan serve
```

---

### 9. Buka di browser

```id="c6y4xz"
http://127.0.0.1:8000
```

Aplikasi akan otomatis mengarah ke:

```id="sq9o6g"
/mahasiswa
```

---

## STRUKTUR PROJECT

Controller (logika program):
app/Http/Controllers/MahasiswaController.php

Model:
app/Models/Mahasiswa.php

Database Migration:
database/migrations

View (tampilan):
resources/views/mahasiswa/

Route:
routes/web.php

---

## FITUR UTAMA

* Tambah data mahasiswa
* Edit data mahasiswa
* Hapus data mahasiswa
* Tampilkan data mahasiswa dalam bentuk tabel

---

## CATATAN

Project ini dibuat sebagai latihan dasar memahami Laravel CRUD tanpa menggunakan CSS agar lebih fokus pada logika program.
