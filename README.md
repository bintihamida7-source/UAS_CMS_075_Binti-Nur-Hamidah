# Direktori Alumni Pendidikan Informatika

Aplikasi direktori alumni berbasis CodeIgniter 3, PHP, Bootstrap, dan MySQL/MariaDB.

## Fitur
- Beranda, daftar alumni, pencarian, dan detail profil.
- Data profil ditampilkan dengan susunan informasi yang sama untuk pengunjung dan admin.
- NIM wajib 12 angka dan nomor telepon wajib diisi.
- Tahun masuk dan tahun lulus dibatasi sampai 2026; tahun lulus tidak boleh lebih awal dari tahun masuk.
- Kategori pekerjaan menggunakan pilihan. Jika memilih Guru, kolom jenis guru akan muncul.
- Admin dapat menambah, mengubah, menghapus, dan mengimpor data alumni dari file `.xlsx` atau `.csv`.
- Alumni dapat membuat akun menggunakan NIM yang sudah terdaftar, login, lalu memperbarui profilnya sendiri.
- Profil menampilkan waktu terakhir diperbarui.

## Persiapan XAMPP
1. Salin folder `alumni_baru` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, lalu impor **satu file saja**, yaitu `db_alumni.sql`.
4. Pastikan database bernama `db_alumni` sudah terbentuk. Konfigurasi koneksi ada di `application/config/database.php`.
5. Buka `http://localhost/alumni_baru/`.

> Jika database lama sudah berisi data, ekspor/backup terlebih dahulu sebelum mengimpor SQL. File SQL menambahkan kolom baru tanpa menghapus tabel alumni yang sudah ada. Perintah `ADD COLUMN IF NOT EXISTS` memerlukan versi MySQL/MariaDB yang mendukung sintaks tersebut.

## Login awal admin
- Username: `admin`
- Password: `admin123`

Segera ganti password admin setelah instalasi untuk keamanan.

## Akun alumni
1. Admin harus memasukkan data alumni terlebih dahulu, termasuk NIM 12 angka.
2. Alumni membuka menu Login lalu memilih **Daftar akun alumni**.
3. Alumni memasukkan NIM yang terdaftar dan membuat kata sandi minimal 8 karakter.
4. Setelah login, alumni dapat membuka profilnya dan memilih **Perbarui Data**.

## Format impor Excel
Gunakan baris pertama sebagai judul kolom dengan urutan/nama berikut (huruf besar-kecil tidak berpengaruh):

`nama, nim, tahun_masuk, tahun_lulus, pekerjaan, kategori_pekerjaan, jenis_guru, telepon, instansi, email, linkedin`

Kolom wajib: `nama`, `nim`, `tahun_masuk`, `tahun_lulus`, `pekerjaan`, dan `telepon`. NIM harus 12 angka, nomor telepon 10–15 angka, dan tahun tidak boleh lebih dari 2026. Data dengan NIM yang sudah terdaftar akan dilewati. File contoh tersedia di `template_import_alumni.csv`.

Untuk file `.xlsx`, server PHP XAMPP perlu mengaktifkan ekstensi `zip` dan `simplexml`. Jika belum tersedia, gunakan file `.csv` yang dapat dibuka dan disimpan melalui Microsoft Excel atau LibreOffice.

## Catatan privasi
Nomor telepon, email, LinkedIn, dan NIM ditampilkan pada halaman profil publik sesuai kebutuhan sistem. Pastikan alumni mengetahui dan menyetujui publikasi informasi kontak sebelum data dipublikasikan.


## Pembaruan versi revisi

1. Salin folder `alumni_baru` ke `C:\xampp\htdocs\` (buat salinan cadangan folder lama terlebih dahulu).
2. Pastikan database `db_alumni` yang lama tetap digunakan. Jangan mengimpor ulang `db_alumni.sql` ke database yang sudah berisi data tanpa memeriksa isinya.
3. Untuk menambahkan kolom yang diperlukan versi ini, buka phpMyAdmin, pilih database `db_alumni`, lalu jalankan isi file `update_database_revisi.sql`. Script tersebut hanya menambah kolom yang belum tersedia dan membuat tabel akun alumni bila belum ada; tidak menghapus data alumni.
4. Jika memakai fitur hitung waktu tunggu kerja, isi Bulan Lulus, Bulan Mulai Bekerja, dan Tahun Mulai Bekerja. Jika informasi bulan belum diketahui, hasil waktu tunggu tidak ditampilkan.
5. Impor Excel menggunakan file `.xlsx` pada worksheet pertama. CSV dengan pemisah koma tetap didukung. Gunakan template yang disertakan.

### Catatan isian guru
Untuk kategori pekerjaan `Guru`, kolom `jenis_guru` diisi nama mata pelajaran saja, misalnya `Informatika` (bukan `Guru Informatika`).
