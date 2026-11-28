# Modul Praktikum CRUD PHP dan MySQL

Modul praktikum mata kuliah Pemrograman Web (PHP native dan MySQL) yang disusun sebagai asisten praktikum, UIN Sultan Maulana Hasanuddin Banten.

## Isi modul

- CRUD data mahasiswa
- CRUD data mata kuliah
- Input KRS yang terintegrasi dengan data mata kuliah

## Teknologi

PHP native, MySQL, XAMPP

## Cara menjalankan

1. Pasang [XAMPP](https://www.apachefriends.org), lalu jalankan **Apache** dan **MySQL**.
2. Salin folder ini ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, buat database bernama `siakad_uinbanten`, lalu **Import** file `siakad_uinbanten.sql`.
4. Buka `http://localhost/[nama-folder]/[file-utama].php` di browser.

Pengaturan koneksi database ada di `config.php` (user `root`, password kosong, khusus untuk komputer lokal).

## Login contoh

Username: `admin`
Password: `admin123`

## Catatan

Data di file SQL hanya data contoh.

## Pembuat

Robiatul Adawiah, mahasiswa S1 Informatika, UIN Sultan Maulana Hasanuddin Banten.
