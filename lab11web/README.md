# Praktikum 11 — PHP OOP Modular (Autentikasi, Session & Otorisasi)

Folder project **`lab11web`** siap dijalankan pada XAMPP (`C:\xampp\htdocs\lab11web`).

## Cara Instalasi & Menjalankan
1. Ekstrak `lab11web.zip` sehingga menghasilkan folder `C:\xampp\htdocs\lab11web`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih database `latihan_1`, lalu jalankan file `database.sql` untuk membuat tabel `users`.
4. Buka aplikasi di browser:
   - Registrasi: `http://localhost/lab11web/auth/register`
   - Login: `http://localhost/lab11web/auth/login`
   - Dashboard: `http://localhost/lab11web/dashboard/index`
   - Daftar Barang: `http://localhost/lab11web/barang/index`
   - Panel Admin: `http://localhost/lab11web/admin/kelola`

## Mengubah Akun Menjadi Admin
Setelah mendaftar melalui halaman registrasi, jalankan query berikut di phpMyAdmin pada database `latihan_1`:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email_anda@example.com';
```
