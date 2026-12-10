# Aplikasi Administrasi User (`ukk21_no.peserta`) — Versi PHP + MySQL + CSS

Aplikasi Web menggunakan **PHP Native (MySQLi)**, **MySQL**, dan **CSS** untuk **Uji Kompetensi Keahlian (UKK) Tahun Pelajaran 2020/2021 — Paket 1 (Kode 2136)**.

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
1. Salin folder ini ke direktori web server Anda dan beri nama `ukk21_no.peserta`, misalnya:
   - XAMPP: `C:\xampp\htdocs\ukk21_no.peserta`
   - Laragon: `C:\laragon\www\ukk21_no.peserta`
2. Nyalakan **Apache** dan **MySQL** di XAMPP/Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), lalu impor file `database/ukk21_no.peserta.sql` (otomatis membuat database `ukk21_no.peserta`, tabel `user_no.peserta`, dan 3 akun demo).
4. Jika MySQL Anda menggunakan password selain kosong, sesuaikan `$db_user` / `$db_pass` di `config/koneksi.php`.
5. Buka browser ke `http://localhost/ukk21_no.peserta`.

## Akun Demo Bawaan
- **Admin**: `admin` / `admin123`
- **User Umum**: `user1` / `user123` atau `siti99` / `siti1234`
