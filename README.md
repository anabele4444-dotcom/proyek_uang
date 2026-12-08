# Catatan Uang Harian

Aplikasi web sederhana untuk mencatat uang masuk dan uang keluar setiap hari. Data tersimpan per bulan, dan setiap pengguna hanya bisa melihat catatannya sendiri. Dibuat dengan Laravel dan MySQL.

## Fitur

**Pengguna (user)**
- Register, login, dan logout
- Mencatat pemasukan dan pengeluaran. Tanggal otomatis hari ini, catatan boleh dikosongkan
- Melihat catatan per bulan (tombol bulan sebelumnya dan berikutnya)
- Melihat total masuk, total keluar, dan sisa uang
- Melihat persentase pengeluaran per kategori
- Mengedit dan menghapus catatan di riwayat

**Admin**
- Semua yang bisa dilakukan user
- Melihat daftar semua user
- Menghapus user (catatan milik user itu ikut terhapus)
- Mengubah role user

## Kategori

| Jenis | Kategori |
|---|---|
| Pemasukan (`income`) | Uang Saku, Gaji, Beasiswa, Lainnya |
| Pengeluaran (`outcome`) | Makan, Transport, Tagihan, Belanja, Hiburan, Pulsa & Data, Lainnya |

Daftar kategori ini sudah disepakati. Jangan mengubahnya tanpa memberi tahu tim.

## Database

**Tabel `users`**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| username | varchar(50), unik | |
| password | varchar(255) | disimpan dalam bentuk hash |
| role | enum('admin','user') | default `user` |

**Tabel `cashflow`**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | FK → users | `ON DELETE CASCADE` |
| status | enum('income','outcome') | |
| kategori | varchar(30) | |
| total | decimal(12,2) | nominal uang |
| dates_time | datetime | tanggal transaksi |
| catatan | varchar(100), boleh kosong | opsional |

Tampilan per bulan didapat dengan memfilter `dates_time`, jadi tidak ada tabel khusus bulan. Sisa uang tidak disimpan, tetapi dihitung dari total pemasukan dikurangi total pengeluaran.

> Nama kolom di atas dipakai bersama oleh front-end dan back-end. Nama field di form HTML harus sama persis dengan nama kolom ini (`status`, `kategori`, `total`, `dates_time`, `catatan`).

## Cara menjalankan di laptop sendiri

Setiap orang menjalankan project dan database **sendiri di laptop masing-masing**. Tidak perlu terhubung ke laptop teman.

**Kebutuhan:** PHP, Composer, Node.js, dan MySQL (bisa dari XAMPP).

```bash
# 1. Ambil kode
git clone <alamat-repo>
cd <nama-folder>

# 2. Pasang library
composer install
npm install

# 3. Siapkan pengaturan
cp .env.example .env          # di Windows: copy .env.example .env
php artisan key:generate
```

Buka file `.env`, lalu isi koneksi database lokalmu:

```
DB_DATABASE=catatan_uang
DB_USERNAME=root
DB_PASSWORD=
```

Buat dulu database kosong bernama `catatan_uang` di phpMyAdmin. Lalu lanjutkan:

```bash
# 4. Buat tabel dan isi data contoh
php artisan migrate --seed

# 5. Jalankan
npm run dev                   # biarkan jalan di satu terminal
php artisan serve             # di terminal lain, lalu buka http://localhost:8000
```

**Akun contoh (dari seeder):** *diisi oleh Back-end 1 setelah seeder jadi*

| Role | Username | Password |
|---|---|---|
| Admin | (isi) | (isi) |
| User | (isi) | (isi) |

## Struktur folder penting

```
app/Http/Controllers/     controller (logika, dikerjakan back-end)
app/Models/               model User dan Cashflow
database/migrations/      struktur tabel (inilah cara tim berbagi database)
database/seeders/         data contoh
resources/views/          tampilan Blade (dikerjakan front-end)
routes/web.php            daftar rute
```

## Pembagian tugas

| Bagian | Tugas |
|---|---|
| **Back-end 1** | Database dan migration, seeder, register, login, logout, hash password, middleware role, fitur admin |
| **Back-end 2** | Tambah, edit, hapus transaksi, riwayat per bulan, total masuk/keluar/sisa, persentase kategori, validasi input |
| **Front-end 1** | Halaman login dan register, halaman admin, navbar dan layout umum |
| **Front-end 2** | Halaman utama: ringkasan bulan, form catat, persentase kategori, riwayat dengan tombol Edit dan Hapus |

## Aturan kerja dengan Git (GitHub flow)

### Aturan utama
1. **Jangan commit langsung ke `main`.** Semua perubahan lewat branch, lalu Pull Request.
2. **`main` harus selalu bisa dijalankan.** Kalau setelah `git pull` project error, berarti ada yang salah di-merge.
3. Setiap Pull Request di-review minimal **satu orang lain** sebelum di-merge.
4. Setelah di-merge, **hapus branch-nya**.

### Nama branch
Format: `jenis/nama-fitur`, huruf kecil, dipisah tanda hubung.

| Jenis | Untuk |
|---|---|
| `be/` | pekerjaan back-end |
| `fe/` | pekerjaan front-end |
| `fix/` | perbaikan bug |

Daftar branch yang direncanakan:

| Branch | Isi | Pemilik |
|---|---|---|
| `be/database-awal` | migration `users` dan `cashflow`, seeder | Back-end 1 |
| `be/auth` | register, login, logout | Back-end 1 |
| `be/admin-user` | middleware role, daftar user, hapus user, ubah role | Back-end 1 |
| `be/transaksi-crud` | tambah, edit, hapus, riwayat per bulan | Back-end 2 |
| `be/ringkasan-bulan` | total, sisa, persentase kategori | Back-end 2 |
| `fe/login-register` | halaman login dan register | Front-end 1 |
| `fe/halaman-admin` | tabel user, hapus user, navbar admin | Front-end 1 |
| `fe/halaman-utama` | ringkasan, form catat, persentase, riwayat | Front-end 2 |

### Urutan merge
1. `be/database-awal` lebih dulu, karena semua fitur butuh tabelnya.
2. `be/auth` dan `fe/login-register`, karena fitur lain butuh login.
3. Sisanya bebas urutannya.

### Langkah kerja sehari-hari

```bash
git checkout main
git pull                                  # selalu ambil versi terbaru dulu
git checkout -b fe/halaman-utama          # buat branch baru

# ...kerjakan, lalu:
git add .
git commit -m "fe: tambah form catat transaksi"
git push -u origin fe/halaman-utama
# buka Pull Request di GitHub
```

Setelah ada yang di-merge ke `main`: `git pull` di `main`, lalu `php artisan migrate` kalau ada migration baru.

Kalau branch-mu sudah berjalan beberapa hari, jalankan `git merge main` di branch-mu supaya konflik tidak menumpuk.

### Format pesan commit
Awali dengan jenisnya:

```
fe: tambah halaman login
be: buat migration tabel cashflow
fix: perbaiki hitungan persentase kategori
```

## Yang tidak boleh masuk ke Git

| Jangan di-commit | Alasan |
|---|---|
| `.env` | berisi password dan kunci rahasia, tiap orang punya sendiri |
| `vendor/` dan `node_modules/` | dibuat otomatis oleh `composer install` dan `npm install` |
| file database asli, log, dan cache | data lokal masing-masing |

Semuanya sudah ada di `.gitignore` bawaan Laravel. Jangan menghapus file `.gitignore`.

## Keamanan dasar (wajib dipatuhi)

- Password selalu di-hash (`Hash::make`), tidak pernah disimpan sebagai teks asli.
- Setiap query transaksi harus memakai `where user_id = (user yang login)`, supaya user tidak bisa melihat atau mengubah data orang lain lewat URL.
- Halaman admin dilindungi middleware yang mengecek `role = 'admin'`. Menyembunyikan menu saja tidak cukup.
- Admin tidak bisa menghapus akunnya sendiri.
- Jangan menulis alamat IP atau `localhost` permanen di kode. Pakai alamat relatif atau pengaturan di `.env`.

## Kalau ada masalah

- **Tabel tidak ditemukan atau kolom tidak ada:** jalankan `php artisan migrate`.
- **Halaman tampil tanpa gaya:** pastikan `npm run dev` sedang berjalan.
- **Error `No application encryption key`:** jalankan `php artisan key:generate`.
- **Konflik saat merge:** jangan panik, kabari tim dan selesaikan bersama.
