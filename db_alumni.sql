-- =============================================================
-- DATABASE UTAMA DIREKTORI ALUMNI PENDIDIKAN INFORMATIKA
-- Satu file untuk struktur database proyek.
-- Backup database terlebih dahulu sebelum mengimpor ke database lama.
-- =============================================================
CREATE DATABASE IF NOT EXISTS db_alumni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_alumni;

CREATE TABLE IF NOT EXISTS alumni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  nim VARCHAR(20) NULL,
  tahun_masuk YEAR NOT NULL,
  tahun_lulus YEAR NOT NULL,
  email VARCHAR(100) NULL,
  linkedin VARCHAR(255) NULL,
  instansi VARCHAR(150) NULL,
  pekerjaan VARCHAR(100) NOT NULL,
  kategori_pekerjaan VARCHAR(80) NULL,
  jenis_guru VARCHAR(100) NULL,
  telepon VARCHAR(20) NULL,
  updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Penambahan kolom untuk database lama (tidak menghapus data yang sudah ada).
ALTER TABLE alumni ADD COLUMN IF NOT EXISTS kategori_pekerjaan VARCHAR(80) NULL;
ALTER TABLE alumni ADD COLUMN IF NOT EXISTS jenis_guru VARCHAR(100) NULL;
ALTER TABLE alumni ADD COLUMN IF NOT EXISTS telepon VARCHAR(20) NULL;
ALTER TABLE alumni ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admin (username, password) VALUES
('admin', '$2y$10$MWsxhkY3neNLXWdP22bCYeNkx/NWjU/suONPSEVRJwyc1xfFykdJy');

-- Akun alumni dibuat mandiri dengan NIM yang sudah terdaftar.
CREATE TABLE IF NOT EXISTS alumni_accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alumni_id INT NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_alumni_account FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh hanya ditambahkan bila belum ada.
INSERT INTO alumni (nama, tahun_masuk, tahun_lulus, pekerjaan, kategori_pekerjaan)
SELECT 'Budi Contoh', 2018, 2022, 'Guru Informatika', 'Guru'
WHERE NOT EXISTS (SELECT 1 FROM alumni WHERE nama='Budi Contoh' AND tahun_masuk=2018 AND tahun_lulus=2022);
INSERT INTO alumni (nama, tahun_masuk, tahun_lulus, pekerjaan, kategori_pekerjaan)
SELECT 'Sari Dummy', 2019, 2023, 'Web Developer', 'Pengembang Perangkat Lunak'
WHERE NOT EXISTS (SELECT 1 FROM alumni WHERE nama='Sari Dummy' AND tahun_masuk=2019 AND tahun_lulus=2023);
INSERT INTO alumni (nama, tahun_masuk, tahun_lulus, pekerjaan, kategori_pekerjaan)
SELECT 'Andi Sampel', 2020, 2024, 'Belum Bekerja', 'Belum Bekerja'
WHERE NOT EXISTS (SELECT 1 FROM alumni WHERE nama='Andi Sampel' AND tahun_masuk=2020 AND tahun_lulus=2024);

-- Catatan: NIM dan nomor telepon wajib diisi melalui form aplikasi.
-- Tahun masuk dan tahun lulus dibatasi maksimal 2026 pada validasi aplikasi.
