# Aplikasi CV Multi-User — UAS Pemrograman Internet

Aplikasi CV dengan **Front End**, **Back End**, dan dukungan **multi user**, dibangun dengan PHP native (PDO) + MySQL, tanpa framework.

## Fitur

- **Front End publik**
  - `http://localhost/project_cv/` → menampilkan CV default (ditentukan oleh Admin)
  - `http://localhost/project_cv/{username}` → menampilkan CV milik user tertentu, mis. `http://localhost/project_cv/cecep_suwanda`
- **Login user** (`login.php`) → user biasa login lalu bisa mengedit CV miliknya sendiri (`edit_cv.php`)
- **Admin Panel** (`/Admin` atau `/admin/index.php`, khusus role admin)
  - Tambah / edit / hapus akun user
  - Edit CV milik user manapun
  - Menentukan user mana yang menjadi **CV default** di homepage
- Password disimpan ter-hash (`password_hash` / bcrypt), proteksi CSRF pada semua form POST, prepared statements (PDO) untuk semua query.

## Struktur Folder

```
project_cv/
├── index.php              # Router utama: CV default & CV per-username
├── login.php               # Login user & admin
├── logout.php
├── edit_cv.php              # User biasa mengedit CV miliknya
├── database.sql             # Skema database + data contoh (seed)
├── .htaccess                 # URL rewrite (agar /project_cv/username tanpa .php)
├── includes/
│   ├── config.php            # Koneksi PDO ke MySQL
│   ├── auth.php               # Login, session, proteksi akses, CSRF
│   └── functions.php           # Ambil/simpan data CV, helper lain
├── templates/
│   └── cv_template.php          # Tampilan CV (dipakai ulang utk semua user)
├── admin/
│   ├── index.php              # Dashboard admin (daftar user, set default)
│   ├── user_form.php           # Tambah/edit akun user
│   ├── edit_cv.php              # Admin edit CV milik user manapun
│   ├── delete_user.php
│   └── set_default.php
└── assets/
    └── style.css              # Desain diadaptasi dari CV asli (navy/gold theme)
```

## Cara Menjalankan (XAMPP / Laragon)

1. Salin folder `project_cv` ke dalam `htdocs` (XAMPP) atau `www` (Laragon).
2. Buat database lewat phpMyAdmin, lalu **import `database.sql`** (ini otomatis membuat tabel `users`, `cv_data`, dan mengisi data contoh).
3. Pastikan `mod_rewrite` Apache aktif (default aktif di XAMPP/Laragon), dan `AllowOverride All` untuk folder htdocs agar `.htaccess` berfungsi.
4. Sesuaikan kredensial database di `includes/config.php` jika perlu (default: host `localhost`, user `root`, password kosong).
5. Buka `http://localhost/project_cv/`.

### Akun contoh (password semua akun: `password123`)

| Username          | Role  | Keterangan                              |
|--------------------|-------|------------------------------------------|
| `admin`            | Admin | Login lewat `/login.php`, akses `/Admin` |
| `putra_aliansyah`  | User  | CV default yang tampil di `/project_cv/` |
| `cecep_suwanda`    | User  | Contoh sesuai URL pada soal UAS          |

## Cara Kerja Routing

`.htaccess` mengarahkan permintaan `/project_cv/{apapun}` yang bukan file/folder nyata ke `index.php?user={apapun}`. `index.php` lalu mencari user tersebut di database dan menampilkan CV-nya lewat `templates/cv_template.php`. Jika tidak ada parameter `user`, ditampilkan CV milik user yang ditandai `is_default = 1` oleh Admin.

`/project_cv/Admin` di-alias lewat rule khusus di `.htaccess` ke folder `admin/`.

## Yang Perlu Anda Lengkapi untuk Pengumpulan

Sesuai instruksi soal:

1. **Upload kode ini ke GitHub** (buat repo baru, push seluruh folder `project_cv`).
2. **Jalankan di localhost**, ambil screenshot dari:
   - Halaman CV default (`/project_cv/`)
   - Halaman CV per-user (`/project_cv/cecep_suwanda` atau username lain)
   - Halaman login
   - Dashboard Admin (`/Admin`)
   - Form edit CV
3. Tempel semua screenshot tsb + **link repo GitHub** ke dalam dokumen Word.
4. Simpan sebagai PDF dengan format nama file: `uas_nim_nama.pdf`.
