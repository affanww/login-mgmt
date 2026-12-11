# Aplikasi Administrasi User dengan PHP + MySQL + CSS

Aplikasi Web menggunakan **PHP Native (MySQLi)**, **MySQL**, dan **CSS** untuk **Proyek Akhir Kompetensi Keahlian Rekayasa Perangkat Lunak**.

## Struktur Folder
```text
ukk21_no.peserta/
├── admin/
│   ├── index.php        # Halaman Indeks Admin + Read + Pencarian/Filter
│   ├── tambah.php       # Create User
│   ├── edit.php         # Update User
│   └── hapus.php        # Delete User
├── assets/
│   └── style.css        # Desain CSS aplikasi
├── config/
│   ├── auth.php         # Session & pembatasan privilege (Admin / Umum)
│   └── koneksi.php      # Koneksi MySQL + helper escape XSS
├── database/
│   └── ukk21_no.peserta.sql
├── umum/
│   └── index.php        # Halaman Indeks Umum
├── index.php            # Halaman Login
├── proses_login.php     # Validasi Login & set Session
├── logout.php           # Hapus Session & kembali ke Login
└── README.md
```

## Cara Menjalankan (XAMPP / Laragon)
1. Salin folder ini ke direktori web server Anda dan beri nama `projek-akhir-php`, misalnya:
   - XAMPP: `C:\xampp\htdocs\projek-akhir-php`
   - Laragon: `C:\laragon\www\projek-akhir-php`
2. Nyalakan **Apache** dan **MySQL** di XAMPP/Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), lalu impor file `database/praktik.sql` (otomatis membuat database `praktik`, tabel `usr`, dan 2 akun demo).
4. Jika MySQL Anda menggunakan password, sesuaikan `$db_user` / `$db_pass` di `config/koneksi.php`.
5. Buka browser ke `http://localhost/projek-akhir-php`.

## Akun Demo Bawaan
- **Admin**: `admin` / `admin123`
- **User Umum**: `TEST`/`12345`
