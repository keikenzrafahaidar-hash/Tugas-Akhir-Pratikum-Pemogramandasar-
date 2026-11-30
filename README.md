# My Digital Space – Personal Project Archive

**Project Rafa Haidar Keitaro**

## Deskripsi Singkat

My Digital Space merupakan aplikasi berbasis web yang dibuat untuk menyimpan, mengelola, dan menampilkan kumpulan proyek pribadi dalam satu tempat.

Aplikasi ini memungkinkan pengguna untuk menambahkan proyek beserta informasi seperti nama proyek, kategori, deskripsi, tanggal, dan gambar dokumentasi. Pengguna juga dapat melihat detail, mengedit, serta menghapus proyek yang telah disimpan.

Proyek ini dikembangkan sebagai Tugas Akhir Praktikum Pemrograman Dasar 2026 menggunakan PHP, HTML, CSS, dan MySQL. Dalam pembuatannya, aplikasi ini menerapkan beberapa materi praktikum seperti variabel, tipe data, array, conditional, looping, function, method, dan Object-Oriented Programming (OOP).

## Tools & Alat yang Digunakan

- **Visual Studio Code** — digunakan sebagai editor untuk menulis dan mengembangkan kode program.
- **PHP** — digunakan sebagai bahasa pemrograman utama untuk mengolah data dan menjalankan fitur aplikasi.
- **HTML** — digunakan untuk membuat struktur halaman web.
- **CSS** — digunakan untuk mengatur tampilan dan desain antarmuka aplikasi.
- **MySQL** — digunakan sebagai database untuk menyimpan data proyek.
- **XAMPP** — digunakan sebagai server lokal untuk menjalankan aplikasi PHP dan MySQL.

## Fitur Utama

- **Menambahkan Proyek** — pengguna dapat menambahkan proyek baru dengan mengisi nama proyek, kategori, deskripsi, tanggal, dan gambar dokumentasi.
- **Menampilkan Daftar Proyek** — aplikasi menampilkan seluruh proyek yang telah disimpan pada halaman utama.
- **Melihat Detail Proyek** — pengguna dapat melihat informasi proyek secara lebih lengkap.
- **Mengedit Proyek** — pengguna dapat mengubah informasi proyek yang sudah tersimpan, termasuk mengganti gambar dokumentasi.
- **Menghapus Proyek** — pengguna dapat menghapus proyek yang sudah tidak diperlukan.
- **Mengunggah Gambar** — pengguna dapat menambahkan gambar sebagai dokumentasi setiap proyek.

## Materi Praktikum yang Diterapkan

Berikut beberapa materi praktikum Pemrograman Dasar yang diterapkan dalam pengembangan aplikasi My Digital Space:

1. **Variabel, Tipe Data, dan Array** — digunakan untuk menyimpan dan mengelola informasi proyek, seperti nama, kategori, deskripsi, tanggal, dan gambar.
2. **Conditional** — digunakan untuk melakukan pengecekan data, validasi formulir, serta menentukan kondisi berdasarkan proses yang dijalankan.
3. **Looping** — digunakan untuk menampilkan seluruh data proyek dari basis data secara berulang pada halaman utama.
4. **Function dan Method** — digunakan untuk mengelompokkan perintah tertentu agar program lebih terstruktur dan mudah digunakan kembali.
5. **Object-Oriented Programming (OOP)** — diterapkan melalui pembuatan class, object, constructor, atribut, method, inheritance, dan overriding.
6. **Graphical User Interface (GUI)** — diterapkan melalui halaman web, formulir, tombol, tampilan daftar proyek, dan desain antarmuka menggunakan HTML dan CSS.

## Struktur Folder Proyek

Berikut merupakan susunan folder dan file dalam aplikasi My Digital Space:

```text
my_digital_space/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── images/
├── classes/
│   ├── Proyek.php
│   └── tes_proyek.php
├── config/
│   └── koneksi.php
├── pages/
│   ├── tambah.php
│   ├── detail.php
│   ├── edit.php
│   └── hapus.php
├── index.php
└── tes_koneksi.php
```

**Keterangan:**
- `assets` — menyimpan file pendukung seperti CSS dan gambar.
- `classes` — berisi class untuk mengelola objek proyek.
- `config` — berisi pengaturan koneksi ke basis data.
- `pages` — berisi halaman untuk menambah, melihat, mengedit, dan menghapus proyek.
- `index.php` — halaman utama yang menampilkan daftar proyek.
- `tes_koneksi.php` — digunakan untuk menguji koneksi ke basis data.

## Instalasi dan Cara Menjalankan

Untuk menjalankan aplikasi My Digital Space di komputer, ikuti langkah-langkah berikut:

1. **Instal XAMPP** pada komputer.
2. **Jalankan Apache dan MySQL** melalui XAMPP Control Panel.
3. **Salin folder proyek** `my_digital_space` ke dalam folder `htdocs`.
4. **Buat basis data** dengan nama `my_digital_space` melalui phpMyAdmin.
5. **Impor file database** — pilih database `my_digital_space` di phpMyAdmin, kemudian klik menu Import dan pilih file `proyek.sql` yang tersedia di repository GitHub.
6. **Periksa konfigurasi koneksi** pada file `config/koneksi.php` agar sesuai dengan pengaturan MySQL di komputer.
7. **Buka aplikasi** melalui browser dengan alamat:

   `http://localhost/my_digital_space/`

## Cara Menggunakan Aplikasi

1. Buka halaman utama My Digital Space.
2. Klik tombol **Tambah Proyek** untuk memasukkan proyek baru.
3. Isi nama proyek, kategori, deskripsi, tanggal, dan unggah gambar dokumentasi.
4. Klik **Simpan Proyek** untuk menyimpan data.
5. Pilih **Lihat Detail** untuk melihat informasi proyek.
6. Gunakan tombol **Edit Proyek** untuk mengubah informasi.
7. Gunakan tombol **Hapus Proyek** jika ingin menghapus data proyek.

## Kredit

- **Pengembang:** Rafa Haidar Keitaro
- **Program Studi:** Teknik Komputer, Universitas Diponegoro
- **Tugas:** Tugas Akhir Praktikum Pemrograman Dasar 2026

## Catatan

Aplikasi My Digital Space dikembangkan sebagai proyek pembelajaran untuk menerapkan materi praktikum Pemrograman Dasar ke dalam bentuk aplikasi berbasis web.

Proyek ini masih dapat dikembangkan lebih lanjut dengan penambahan fitur sesuai kebutuhan.
