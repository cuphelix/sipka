# SIPKA (Sistem Informasi Pencatatan Kerusakan Aset)

Aplikasi web untuk mencatat, menyimpan, mencari, dan menelusuri riwayat kerusakan aset di PT APACARI INTEGRASI INDONESIA.

Dibangun dengan **CodeIgniter 4.7**, **PHP 8.2 atau lebih baru**, **PostgreSQL**, dan **Bootstrap 5.3**.

## Fitur

1. Login dan logout admin (halaman lain tidak bisa dibuka sebelum login)
2. Dashboard: jumlah aset, jumlah kerusakan, kerusakan bulan ini, aset rusak, kerusakan terbaru, dan kerusakan per kategori
3. Data aset: tambah, ubah, hapus, cari, filter kategori dan kondisi
4. Data kerusakan: catat kerusakan beserta foto (maksimal 5 foto, JPG atau PNG, 2 MB per foto), ubah, hapus, cari, filter jenis dan bulan
5. Riwayat kerusakan per aset, lengkap dengan foto
6. Laporan per periode dan kategori, bisa dicetak (atau disimpan sebagai PDF) dan diekspor ke Excel

Akun bawaan:

| Peran | Username | Kata sandi |
|---|---|---|
| Super Admin | `superadmin` | `superadmin123` |
| Admin | `admin` | `admin123` |

Super Admin punya semua menu Admin ditambah menu **Kelola Akun** untuk menambah, mengubah, dan menghapus akun admin.

---

## Cara menjalankan di Windows

### 1. Siapkan PHP

Pakai **XAMPP** (versi PHP 8.2 ke atas) atau **Laragon**. Yang dipakai hanya PHP-nya, Apache dan MySQL tidak perlu dinyalakan.

Buka `php.ini` (XAMPP: `C:\xampp\php\php.ini`), cari baris berikut lalu **hapus tanda `;` di depannya**:

```
extension=intl
extension=mbstring
extension=fileinfo
extension=pgsql
extension=pdo_pgsql
extension=zip
```

Simpan. Cek di terminal (PowerShell atau CMD):

```
php -v
php -m
```

Pastikan `intl`, `mbstring`, `pgsql`, dan `fileinfo` muncul di daftar `php -m`.

> Kalau perintah `php` tidak dikenal, tambahkan folder PHP (misalnya `C:\xampp\php`) ke PATH Windows, lalu buka ulang terminal.

### 2. Siapkan PostgreSQL

1. Unduh dan instal PostgreSQL dari https://www.postgresql.org/download/windows/ (pgAdmin ikut terpasang).
2. Saat instalasi, **catat kata sandi user `postgres`**.
3. Buka **pgAdmin**, klik kanan **Databases**, pilih **Create > Database**, beri nama `sipka`, lalu Save.

### 3. Atur koneksi database

Buka file `.env` di folder proyek, lalu ganti `ISI_PASSWORD_POSTGRES_ANDA` dengan kata sandi user `postgres` tadi:

```
database.default.password = passwordAnda
```

### 4. Buat tabel dan isi data awal

Database PostgreSQL tidak berupa file di folder proyek. Isinya dibuat dengan salah satu cara berikut.

**Cara A, lewat pgAdmin (tanpa terminal):** klik kanan database `sipka`, pilih **Query Tool**, buka file `sipka.sql` dari folder proyek (ikon folder di Query Tool), lalu tekan **F5**. Setelah itu langsung ke langkah 5.

**Cara B, lewat terminal:** buka terminal **di dalam folder proyek** ini, lalu jalankan:

```
php spark migrate
php spark db:seed SipkaSeeder
```

Perintah pertama membuat tabel `users`, `aset`, `kerusakan_aset`, dan `foto_kerusakan`. Perintah kedua mengisi akun Super Admin dan Admin, 48 aset, dan 8 contoh catatan kerusakan.

### 5. Jalankan aplikasi

```
php spark serve
```

Buka **http://localhost:8080** di browser, lalu login dengan `superadmin` / `superadmin123` atau `admin` / `admin123`.

Untuk menghentikan server, tekan `Ctrl + C` di terminal.

---

## Memakai Supabase (database online)

Supabase adalah PostgreSQL yang di-hosting online, jadi kode SIPKA tidak perlu diubah. Langkah 2 sampai 4 di atas diganti dengan langkah berikut:

1. Buat proyek baru di https://supabase.com. **Catat database password** yang diminta saat membuat proyek.
2. Buka menu **SQL Editor**, klik **New query**, tempel seluruh isi file `sipka-supabase.sql`, lalu klik **Run**. File ini membuat tabel, mengisi data awal, dan mengunci tabel dari akses Data API publik (RLS).
3. Klik tombol **Connect** di bagian atas dasbor proyek, pilih **Session pooler**, lalu catat **host**, **port**, dan **user**-nya.
4. Salin isi `.env.supabase` ke `.env`, lalu ganti `HOST_POOLER`, `PROJECT_REF`, dan `PASSWORD_DB` dengan data dari langkah 1 dan 3.
5. Jalankan `php spark serve` seperti biasa. Ekstensi `pgsql` di `php.ini` tetap harus aktif.

Catatan:

- Pakai **Session pooler**, bukan Direct connection. Direct connection Supabase hanya mendukung IPv6, sedangkan kebanyakan jaringan rumah dan kampus masih IPv4.
- Laptop harus terhubung ke internet selama aplikasi dipakai.
- Proyek Supabase gratis akan dijeda otomatis kalau tidak dipakai selama sekitar seminggu. Buka dasbor Supabase lalu klik **Restore** untuk menyalakannya lagi.
- Foto kerusakan tetap disimpan di folder `public/uploads/kerusakan` di laptop, bukan di Supabase.
- Jangan matikan RLS di tabel SIPKA. Tanpa RLS, isi tabel (termasuk hash kata sandi) bisa dibaca siapa saja yang punya anon key proyek.

---

## Kalau ada masalah

| Pesan | Penyebab dan solusi |
|---|---|
| `Unable to connect to the database` | Kata sandi di `.env` salah, atau layanan PostgreSQL belum berjalan. Cek di aplikasi **Services** Windows, layanan `postgresql-x64-...` harus berstatus Running. |
| `Call to undefined function pg_connect()` | Ekstensi `pgsql` belum aktif di `php.ini`. |
| `The framework needs the following extension(s) installed and loaded: intl` | Ekstensi `intl` belum aktif di `php.ini`. |
| Ekspor Excel menghasilkan berkas `.csv` | Ekstensi `zip` belum aktif. Berkas CSV tetap bisa dibuka di Excel. Aktifkan `extension=zip` agar hasilnya `.xlsx`. |
| Ingin mengulang data dari awal | Jalankan `php spark migrate:refresh` lalu `php spark db:seed SipkaSeeder`. Semua data akan terhapus. |

Saat `CI_ENVIRONMENT = development`, pesan error ditampilkan lengkap dan ada ikon toolbar kecil di pojok kanan bawah. Untuk mengambil screenshot laporan, ubah menjadi `CI_ENVIRONMENT = production` agar ikon itu hilang.

---

## Struktur folder penting

Aplikasi memakai pola **MVC (Model-View-Controller)**:

```
app/
  Config/Routes.php           daftar alamat halaman
  Controllers/                logika tiap halaman
    Auth.php                  login dan logout
    Dashboard.php             ringkasan
    Aset.php                  data aset
    Kerusakan.php             pencatatan kerusakan dan foto
    Riwayat.php               riwayat kerusakan per aset
    Laporan.php               laporan, cetak, ekspor Excel
  Models/                     akses tabel database
  Views/                      tampilan HTML tiap halaman
  Filters/AuthFilter.php      menolak akses sebelum login
  Database/Migrations/        struktur tabel (sesuai ERD)
  Database/Seeds/             data awal
  Helpers/sipka_helper.php    format tanggal Indonesia, daftar pilihan
  Libraries/XlsxSederhana.php pembuat berkas Excel
  Validation/SipkaRules.php   aturan: tanggal tidak boleh melewati hari ini
  Language/id/Validation.php  pesan validasi berbahasa Indonesia
public/
  assets/                     Bootstrap, ikon, dan CSS aplikasi
  uploads/kerusakan/          tempat foto kerusakan disimpan
```

## Catatan keamanan

- Kata sandi disimpan dalam bentuk hash (`password_hash`).
- Semua form dilindungi token CSRF.
- Aset yang sudah memiliki catatan kerusakan tidak bisa dihapus, supaya riwayatnya tidak hilang.
- Setiap penghapusan meminta konfirmasi terlebih dahulu.
- Ganti kata sandi admin bawaan sebelum dipakai sungguhan.
