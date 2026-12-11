# REST API Province, City, and District

## Identitas Mahasiswa

- Nama: Abdul Nabil Qois Marzuqi
- NIM: 24010110021
- Mata Kuliah: Pemrograman Web Service

## Deskripsi Proyek

Proyek ini merupakan implementasi REST API menggunakan Laravel dan MariaDB untuk mengelola data provinsi, kota atau kabupaten, serta kecamatan. API menyediakan operasi untuk menampilkan, menambahkan, memperbarui, dan menghapus data.

## Perhitungan Provinsi

Penentuan provinsi dilakukan berdasarkan dua digit terakhir NIM, yaitu 21.

Rumus perhitungan:

(21 mod 38) + 1 = 22

Berdasarkan urutan provinsi yang digunakan dalam tugas, nomor 22 adalah Kalimantan Selatan dengan kode provinsi 63.

## Teknologi yang Digunakan

- Laravel
- PHP
- MariaDB
- REST API
- Postman untuk pengujian API
- Git dan GitHub untuk version control

## Daftar Endpoint API

Semua endpoint menggunakan prefix `/api`.

### Province

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/provinces` | Menampilkan daftar provinsi |
| POST | `/api/provinces` | Menambahkan provinsi |
| GET | `/api/provinces/{province}` | Menampilkan detail provinsi |
| PUT/PATCH | `/api/provinces/{province}` | Memperbarui provinsi |
| DELETE | `/api/provinces/{province}` | Menghapus provinsi |

### City

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Menampilkan daftar kota atau kabupaten |
| POST | `/api/cities` | Menambahkan kota atau kabupaten |
| GET | `/api/cities/{city}` | Menampilkan detail kota atau kabupaten |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui kota atau kabupaten |
| DELETE | `/api/cities/{city}` | Menghapus kota atau kabupaten |
| GET | `/api/provinces/{province}/cities` | Menampilkan kota atau kabupaten berdasarkan provinsi |

### District

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/districts` | Menampilkan daftar kecamatan |
| POST | `/api/districts` | Menambahkan kecamatan |
| GET | `/api/districts/{district}` | Menampilkan detail kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui kecamatan |
| DELETE | `/api/districts/{district}` | Menghapus kecamatan |
| GET | `/api/cities/{city}/districts` | Menampilkan kecamatan berdasarkan kota atau kabupaten |

## Fitur

- Validasi data saat penambahan dan pembaruan.
- Relasi antara provinsi, kota atau kabupaten, dan kecamatan.
- Pagination untuk daftar data.
- Pengurutan data berdasarkan kode.
- Soft delete untuk data yang dihapus.
- Pencegahan penghapusan provinsi yang masih memiliki kota atau kabupaten.
- Pencegahan penghapusan kota atau kabupaten yang masih memiliki kecamatan.
- Respons JSON untuk error data atau endpoint yang tidak ditemukan.

## Cara Menjalankan Proyek

1. Clone repository ini.
2. Masuk ke folder proyek Laravel.
3. Instal dependency menggunakan Composer.
4. Buat database MariaDB dengan nama `webservice-laravel`.
5. Konfigurasikan koneksi database pada file `.env`.
6. Jalankan migration dan seeder sesuai konfigurasi proyek.
7. Jalankan server Laravel.

Perintah untuk instalasi dan menjalankan server:

```bash
composer install
php artisan migrate --seed
php artisan serve
```

API dapat diakses melalui `http://127.0.0.1:8000/api`.

## Pengujian API

Pengujian endpoint dilakukan menggunakan Postman dengan metode HTTP yang sesuai. Pengujian mencakup pengambilan data, penambahan data, pembaruan data, penghapusan data, validasi input, relasi antardata, serta penanganan error.

Contoh endpoint pengit statusgujian:

- `GET /api/provinces`
- `GET /api/provinces/9/cities`
- `GET /api/cities/1/districts`
- `GET /api/tes` untuk menguji endpoint yang tidak tersedia.

## Repository

Source code proyek tersedia di GitHub:

https://github.com/Bil224/pws-24010110021.git
