# Lab9Web – Praktikum 9 PHP Modular

## 1. Deskripsi Project

Project ini merupakan hasil Praktikum 9 Pemrograman Web dengan topik PHP Modular.

Aplikasi dikembangkan menggunakan PHP Native dan MySQL dengan menerapkan modularisasi program, template halaman, function, struktur direktori, routing, dan integrasi CRUD.

Project ini mengintegrasikan aplikasi pengelolaan data barang dari Praktikum 8.

## 2. Teknologi yang Digunakan

- PHP Native
- MySQL
- XAMPP
- Apache
- MySQLi
- HTML dan CSS
- Visual Studio Code

## 3. Kebutuhan Perangkat

- Windows 10/11
- XAMPP
- PHP
- MySQL
- Browser
- Visual Studio Code

## 4. Cara Menjalankan Aplikasi

1. Salin folder project ke direktori `C:\xampp\htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Pastikan database `latihan1` sudah tersedia di phpMyAdmin.
4. Pastikan tabel `data_barang` tersedia.
5. Buka browser.
6. Akses alamat:

   `http://localhost/lab9_php_modular/`

## 5. Struktur Direktori

```text
lab9_php_modular/
├── assets/
│   ├── css/
│   └── js/
├── config/
│   └── database.php
├── gambar/
├── helpers/
│   └── functions.php
├── modules/
|   ├── auth/
│   ├── barang/
│       ├── add.php
│       ├── delete.php
│       ├── edit.php
│       └── list.php
|   └── user/
        ├── add.php
        ├── edit.php
        └── list.php
├── views/
│   ├── 404.php
│   ├── dashboard.php
│   ├── footer.php
│   └── header.php
├── index.php
└──README.md

```

## 6. Fitur Aplikasi

- Dashboard
- Template header dan footer
- Library function PHP
- Routing menggunakan parameter URL
- Validasi whitelist dan halaman 404
- Menampilkan data barang
- Menambahkan data barang
- Mengedit data barang
- Menghapus data barang
- Upload gambar barang

## 7. Daftar Routing

| URL | Fungsi |
|---|---|
| `index.php` | Dashboard |
| `index.php?page=about` | Tentang |
| `index.php?page=kontak` | Kontak |
| `index.php?page=user/list` | Data pengguna |
| `index.php?page=user/add` | Tambah pengguna |
| `index.php?page=barang/list` | Daftar barang |
| `index.php?page=barang/add` | Tambah barang |
| `index.php?page=barang/edit&id=1` | Edit barang |

## 8. Database

Nama database: `latihan1`

Nama tabel utama: `data_barang`

Koneksi database dikelola melalui `config/database.php` menggunakan MySQLi.

## 9. Hasil Praktikum

Praktikum ini menerapkan konsep modularisasi PHP dengan memisahkan konfigurasi, tampilan, helper, dan modul aplikasi.

Aplikasi juga mengintegrasikan fitur CRUD untuk pengelolaan data barang.

## 10. Kesimpulan

Melalui praktikum ini, mahasiswa memahami penerapan modularisasi pada aplikasi PHP, penggunaan function, pemanggilan file, pengelolaan template, serta routing menggunakan whitelist.

Integrasi CRUD menunjukkan bahwa aplikasi dapat dikembangkan dengan struktur yang lebih terorganisasi, mudah dipelihara, dan dapat digunakan kembali.