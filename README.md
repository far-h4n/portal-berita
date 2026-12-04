# WartaNusantara - Portal Berita (Laravel)

Aplikasi portal berita berbasis web yang dibangun dengan **Laravel 12** dan **Bootstrap 5**
untuk memenuhi **Tugas Pengganti UTS** mata kuliah Penerapan Teknologi Internet.

## Anggota Kelompok

| Nama | NIM |
|------|-----|
| Farhan Awaludin | 10124154 |
| Mohammad Azril | 10124148 |

Kelas: IF-4

## Deskripsi Aplikasi

Pengelolaan publikasi berita sering terkendala pencatatan artikel yang belum terstruktur,
sulitnya mengelompokkan berita berdasarkan kategori, serta moderasi komentar pembaca.
**WartaNusantara** menyediakan sistem manajemen konten (CMS) berita sehingga redaksi dapat
mengelola artikel, kategori, penulis, dan komentar secara terpusat dan terautentikasi,
sementara pembaca umum dapat membaca berita dan berkomentar tanpa login.

## Fitur Utama

1. **Authentication:** login, register, dan logout. Panel admin (`/admin`) hanya dapat diakses
   setelah login (middleware `auth`).
2. **Persetujuan akun:** akun yang baru mendaftar berstatus *editor* dan belum aktif.
   Akun baru baru bisa login setelah disetujui Admin Utama.
3. **Authorization (Gate + middleware):** menu dan halaman **Kelola Akun** (setujui/hapus akun)
   hanya bisa diakses oleh role `admin` melalui Gate `manage-users` (`can:manage-users`).
4. **CRUD Kategori (`categories`):** slug dibuat otomatis dan dijamin unik.
5. **CRUD Penulis (`authors`):** profil jurnalis beserta jumlah artikelnya.
6. **CRUD Artikel (`articles`):** relasi ke kategori dan penulis, status `draft`/`published`,
   upload thumbnail, dan slug unik otomatis.
7. **CRUD Komentar (`comments`):** pembaca menambah komentar di halaman berita (Create),
   admin melihat, memoderasi/mengubah, dan menghapus komentar (Read, Update, Delete).
8. **Validasi form & keamanan dasar:** validasi di semua form dan `@csrf` pada seluruh form.
9. **Halaman publik:** daftar berita dengan filter kategori, pencarian, dan paginasi.

## Struktur Tabel & Relasi

| Tabel | Kolom utama |
|-------|-------------|
| `users` | `name`, `email`, `password`, `role` (`admin`/`editor`), `is_approved` |
| `categories` | `name`, `slug`, `description` |
| `authors` | `name`, `email`, `specialization`, `bio` |
| `articles` | `category_id`, `author_id`, `title`, `slug`, `thumbnail`, `excerpt`, `content`, `status`, `published_at` |
| `comments` | `article_id`, `reader_name`, `reader_email`, `body`, `is_approved` |

Relasi:
- `Category` hasMany `Article`; `Article` belongsTo `Category`
- `Author` hasMany `Article`; `Article` belongsTo `Author`
- `Article` hasMany `Comment`; `Comment` belongsTo `Article`

## Teknologi yang Digunakan

- PHP 8.2+ dan Laravel 12 (Eloquent ORM, migration, seeder, Gate, middleware)
- Blade Template, Bootstrap 5.3, Bootstrap Icons
- Database MySQL

## Cara Menjalankan Aplikasi

Prasyarat: PHP 8.2+ (ekstensi `zip`, `pdo_mysql`, `mbstring`, `xml`, `curl`), Composer, dan MySQL (XAMPP).

```bash
# 1. Ambil source code
git clone https://github.com/far-h4n/portal-berita.git
cd portal-berita

# 2. Install dependency
composer install

# 3. Siapkan konfigurasi (gunakan 'copy' di Windows CMD atau 'cp' di Git Bash/Mac/Linux)
copy .env.example .env
php artisan key:generate
```

4. Buat database baru bernama **`portal_berita`** (collation `utf8mb4_unicode_ci`) di phpMyAdmin, lalu buka file `.env` dan sesuaikan pengaturan database menjadi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_berita
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi tabel, link penyimpanan gambar, dan nyalakan server:

```bash
# Buat tabel dan isi data awal
php artisan migrate --seed

# Link penyimpanan thumbnail
php artisan storage:link

# Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000`. Panel admin ada di `http://127.0.0.1:8000/login`.

**Akun demo Admin Utama:** `admin@berita.test` / `password123`

> File `.env` berisi konfigurasi lokal dan **tidak** diunggah ke GitHub (sudah ada di `.gitignore`).
