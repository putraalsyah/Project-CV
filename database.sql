-- =====================================================
-- project_cv - Database Schema
-- UAS Pemrograman Internet - Aplikasi CV Multi User
-- =====================================================

CREATE DATABASE IF NOT EXISTS project_cv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE project_cv;

-- Tabel users: menyimpan akun admin & user biasa
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    is_admin    TINYINT(1)   NOT NULL DEFAULT 0,
    is_default  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel cv_data: menyimpan isi CV masing-masing user (1 user = 1 CV)
CREATE TABLE IF NOT EXISTS cv_data (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL UNIQUE,
    nama_lengkap    VARCHAR(150) NOT NULL,
    subtitle        VARCHAR(150) DEFAULT '',
    tempat_lahir    VARCHAR(100) DEFAULT '',
    tanggal_lahir   VARCHAR(50)  DEFAULT '',
    jenis_kelamin   VARCHAR(30)  DEFAULT '',
    status          VARCHAR(50)  DEFAULT '',
    alamat          TEXT,
    telepon         VARCHAR(50)  DEFAULT '',
    email           VARCHAR(100) DEFAULT '',
    tagline         TEXT,
    pendidikan      JSON,   -- array of {tahun, jenjang, nama_sekolah, keterangan}
    pengalaman      JSON,   -- array of {tahun, judul, deskripsi}
    keahlian        JSON,   -- array of {nama, persen}
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- SEED DATA
-- =====================================================
-- Password default untuk SEMUA akun di bawah = "password123"
-- Hash dibuat dengan password_hash('password123', PASSWORD_DEFAULT)

INSERT INTO users (username, password, is_admin, is_default) VALUES
('admin',          '$2y$10$2D01btqY0Tw6F23Iyp6TTOLjHFc2UlgkyB7j/4Q0CFTg/5etaBFqS', 1, 0),
('putra_aliansyah','$2y$10$2D01btqY0Tw6F23Iyp6TTOLjHFc2UlgkyB7j/4Q0CFTg/5etaBFqS', 0, 1),
('cecep_suwanda',  '$2y$10$2D01btqY0Tw6F23Iyp6TTOLjHFc2UlgkyB7j/4Q0CFTg/5etaBFqS', 0, 0);

-- CV Putra Aliansyah (default CV yang tampil di /project_cv)
INSERT INTO cv_data (user_id, nama_lengkap, subtitle, tempat_lahir, tanggal_lahir, jenis_kelamin, status, alamat, telepon, email, tagline, pendidikan, pengalaman, keahlian)
VALUES (
  (SELECT id FROM users WHERE username = 'putra_aliansyah'),
  'Putra Aliansyah',
  'Fresh Graduate · IPA',
  'Bandung',
  '20 Januari 2004',
  'Laki-laki',
  'Belum Menikah',
  'Kp. Wanir RT05/RW05, Ds. Maruyung, Kec. Pacet, Kab. Bandung',
  '+62 895 3818 95959',
  'putraaliansyah88@gmail.com',
  'Lulusan SMA jurusan IPA dengan pengalaman dalam kegiatan kepemiluan. Siap berkontribusi, disiplin, dan memiliki semangat belajar yang tinggi.',
  JSON_ARRAY(
    JSON_OBJECT('tahun','2013 - 2016','jenjang','Sekolah Dasar','nama_sekolah','SDN 1 Lemburawi','keterangan','Lulus'),
    JSON_OBJECT('tahun','2016 - 2020','jenjang','Sekolah Menengah Pertama','nama_sekolah','SMP Islam Pacet','keterangan','Lulus'),
    JSON_OBJECT('tahun','2020 - 2023','jenjang','Sekolah Menengah Atas · Jurusan IPA','nama_sekolah','SMAN 1 Kertasari','keterangan','Lulus · Jurusan IPA')
  ),
  JSON_ARRAY(
    JSON_OBJECT('tahun','2024','judul','Anggota KPPS - PEMILU','deskripsi','Kelompok Penyelenggara Pemungutan Suara · Pemilu Umum'),
    JSON_OBJECT('tahun','2024','judul','Anggota KPPS - PILKADA','deskripsi','Kelompok Penyelenggara Pemungutan Suara · Pilkada Serentak')
  ),
  JSON_ARRAY(
    JSON_OBJECT('nama','Kerja Tim','persen',90),
    JSON_OBJECT('nama','Komunikasi','persen',85),
    JSON_OBJECT('nama','Administrasi','persen',80),
    JSON_OBJECT('nama','Ketelitian','persen',88)
  )
);

-- CV contoh kedua: cecep_suwanda (sesuai contoh URL pada soal UAS)
INSERT INTO cv_data (user_id, nama_lengkap, subtitle, tempat_lahir, tanggal_lahir, jenis_kelamin, status, alamat, telepon, email, tagline, pendidikan, pengalaman, keahlian)
VALUES (
  (SELECT id FROM users WHERE username = 'cecep_suwanda'),
  'Cecep Suwanda, S.Si., M.Kom.',
  'Dosen · Teknik Informatika',
  'Bandung',
  '-',
  'Laki-laki',
  'Menikah',
  'Universitas Bale Bandung, Bandung',
  '-',
  'cecep.suwanda@example.ac.id',
  'Dosen Pemrograman Internet, Fakultas Teknologi Informasi, Universitas Bale Bandung.',
  JSON_ARRAY(
    JSON_OBJECT('tahun','-','jenjang','S1 Sains','nama_sekolah','-','keterangan','S.Si.'),
    JSON_OBJECT('tahun','-','jenjang','S2 Ilmu Komputer','nama_sekolah','-','keterangan','M.Kom.')
  ),
  JSON_ARRAY(
    JSON_OBJECT('tahun','-','judul','Dosen Pemrograman Internet','deskripsi','Program Studi Teknik Informatika, Universitas Bale Bandung')
  ),
  JSON_ARRAY(
    JSON_OBJECT('nama','Pemrograman Web','persen',95),
    JSON_OBJECT('nama','Basis Data','persen',92)
  )
);
