-- =====================================================================
-- SIPENDI - Sistem Informasi Pendidikan Pengadilan Negeri Yogyakarta
-- Skema database (MySQL 8 / MariaDB 10.5+)  | charset utf8mb4
--
-- ALUR UTAMA
--   Pemohon (tamu/pemagang) --ajukan--> HUKUM (verifikasi: setuju/proses/tolak)
--        --setuju--> KEPEGAWAIAN (role internal: kesekretariatan; penempatan unit)
--        --ditempatkan--> HAKIM (menerima info/notifikasi)
--
-- STATUS PENGAJUAN (kolom pengajuan.status)
--   draft > menunggu_verifikasi > [dalam_proses] > disetujui > ditempatkan
--         > berjalan > selesai          (cabang: ditolak, dibatalkan)
--   'disetujui' = lolos Hukum, antre di Kesekretariatan.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS sipendi
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sipendi;

-- ---------------------------------------------------------------------
-- 1. AKUN & ROLE
-- ---------------------------------------------------------------------
CREATE TABLE roles (
  id    TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  kode  ENUM('pemohon','hukum','kesekretariatan','hakim') NOT NULL UNIQUE,
  nama  VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  role_id       TINYINT UNSIGNED NOT NULL,
  nama          VARCHAR(150) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  no_hp         VARCHAR(20) NULL,
  foto          VARCHAR(255) NULL,
  aktif         TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id),
  INDEX idx_users_role (role_id)
) ENGINE=InnoDB;

-- Data diri pemohon (tamu/pemagang). 1 user pemohon = 1 profil.
CREATE TABLE profil_pemohon (
  user_id        INT UNSIGNED PRIMARY KEY,
  jenis_pemohon  ENUM('mahasiswa','siswa','umum') NOT NULL DEFAULT 'mahasiswa',
  no_identitas   VARCHAR(30) NOT NULL COMMENT 'NIM / NIS / NIK',
  institusi      VARCHAR(150) NOT NULL COMMENT 'Universitas / sekolah / instansi',
  fakultas       VARCHAR(100) NULL,
  program_studi  VARCHAR(100) NULL COMMENT 'Prodi / jurusan',
  semester       TINYINT UNSIGNED NULL,
  alamat         TEXT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_profil_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. MASTER: UNIT, KUOTA, BIDANG HUKUM, HAKIM
-- ---------------------------------------------------------------------
CREATE TABLE unit_penempatan (
  id    SMALLINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  kode  VARCHAR(20) NOT NULL UNIQUE,
  nama  VARCHAR(100) NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Kuota per unit per bulan (periode = tanggal 1 bulan tersebut).
CREATE TABLE kuota_unit (
  id       INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  unit_id  SMALLINT UNSIGNED NOT NULL,
  periode  DATE NOT NULL COMMENT 'selalu tanggal 1, mis. 2026-12-01',
  kuota    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_kuota (unit_id, periode),
  CONSTRAINT fk_kuota_unit FOREIGN KEY (unit_id) REFERENCES unit_penempatan(id)
) ENGINE=InnoDB;

CREATE TABLE bidang_hukum (
  id   SMALLINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE hakim (
  id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id     INT UNSIGNED NULL UNIQUE COMMENT 'akun login hakim (role hakim)',
  unit_id     SMALLINT UNSIGNED NULL COMMENT 'unit/kamar tempat hakim bertugas; dasar notifikasi penempatan',
  nama_lengkap VARCHAR(150) NOT NULL COMMENT 'termasuk gelar',
  nip         VARCHAR(25) NULL UNIQUE,
  jabatan     VARCHAR(100) NOT NULL DEFAULT 'Hakim' COMMENT 'Ketua / Wakil / Hakim / Panitera Pengganti',
  bio         TEXT NULL,
  bersedia_narasumber TINYINT(1) NOT NULL DEFAULT 1,
  aktif       TINYINT(1) NOT NULL DEFAULT 1,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hakim_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_hakim_unit FOREIGN KEY (unit_id) REFERENCES unit_penempatan(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE hakim_bidang (
  hakim_id  INT UNSIGNED NOT NULL,
  bidang_id SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (hakim_id, bidang_id),
  CONSTRAINT fk_hb_hakim  FOREIGN KEY (hakim_id)  REFERENCES hakim(id) ON DELETE CASCADE,
  CONSTRAINT fk_hb_bidang FOREIGN KEY (bidang_id) REFERENCES bidang_hukum(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE hukum_pelatihan_hakim (
  id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  hakim_id        INT UNSIGNED NOT NULL,
  nama_pelatihan  VARCHAR(200) NOT NULL,
  penyelenggara   VARCHAR(150) NOT NULL,
  tanggal         DATE NOT NULL,
  status          ENUM('direncanakan','selesai') NOT NULL DEFAULT 'direncanakan',
  created_by      INT UNSIGNED NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_hph_hakim FOREIGN KEY (hakim_id) REFERENCES hakim(id),
  CONSTRAINT fk_hph_user FOREIGN KEY (created_by) REFERENCES users(id),
  INDEX idx_hph_tanggal (tanggal)
) ENGINE=InnoDB;

CREATE TABLE hukum_dokumentasi (
  id           INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  judul        VARCHAR(200) NOT NULL,
  kategori     VARCHAR(100) NOT NULL,
  tanggal      DATE NOT NULL,
  keterangan   TEXT NULL,
  nama_asli    VARCHAR(255) NOT NULL,
  path         VARCHAR(255) NOT NULL,
  mime         VARCHAR(100) NOT NULL,
  ukuran_byte  INT UNSIGNED NOT NULL,
  created_by   INT UNSIGNED NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hd_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_hd_tanggal (tanggal)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. PENGAJUAN (inti sistem)
--    Satu tabel induk untuk 3 jenis layanan menu; detail khusus di tabel anak 1:1.
-- ---------------------------------------------------------------------
CREATE TABLE pengajuan (
  id               INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nomor_pengajuan  VARCHAR(30) NOT NULL UNIQUE COMMENT 'mis. PKL/2026/12/0001',
  pemohon_id       INT UNSIGNED NULL COMMENT 'NULL selama pengajuan tamu belum diklaim',
  jenis            ENUM('pkl_magang','penelitian_riset','skripsi_ta','narasumber') NOT NULL,
  instansi_asal    VARCHAR(150) NOT NULL,
  judul            VARCHAR(255) NOT NULL COMMENT 'judul kegiatan / skripsi / tema',
  tgl_mulai        DATE NOT NULL,
  tgl_selesai      DATE NOT NULL,
  jumlah_peserta   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  keterangan       TEXT NULL,
  status           ENUM('draft','menunggu_verifikasi','dalam_proses','disetujui',
                        'ditempatkan','berjalan','selesai','ditolak','dibatalkan')
                   NOT NULL DEFAULT 'draft',
  diajukan_at      DATETIME NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pj_pemohon FOREIGN KEY (pemohon_id) REFERENCES users(id),
  CONSTRAINT chk_pj_tgl CHECK (tgl_selesai >= tgl_mulai),
  INDEX idx_pj_status_jenis (status, jenis),
  INDEX idx_pj_pemohon (pemohon_id),
  INDEX idx_pj_tgl (tgl_mulai, tgl_selesai)
) ENGINE=InnoDB;

-- Data pemohon tamu; dipindahkan ke users/profil_pemohon setelah pengajuan disetujui.
CREATE TABLE pengajuan_pemohon_tamu (
  pengajuan_id   INT UNSIGNED PRIMARY KEY,
  nama           VARCHAR(150) NOT NULL,
  email          VARCHAR(150) NOT NULL,
  no_hp          VARCHAR(20) NULL,
  jenis_pemohon  ENUM('mahasiswa','siswa','umum') NOT NULL,
  no_identitas   VARCHAR(30) NOT NULL,
  institusi      VARCHAR(150) NOT NULL,
  fakultas       VARCHAR(100) NULL,
  program_studi  VARCHAR(100) NULL,
  semester       TINYINT UNSIGNED NULL,
  alamat         TEXT NULL,
  kode_akses_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pjt_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Anggota rombongan (PKL berkelompok, mis. 8 mahasiswa).
CREATE TABLE pengajuan_peserta (
  id           INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id INT UNSIGNED NOT NULL,
  nama         VARCHAR(150) NOT NULL,
  no_identitas VARCHAR(30) NOT NULL,
  program_studi VARCHAR(100) NULL,
  no_hp        VARCHAR(20) NULL,
  unit_id      SMALLINT UNSIGNED NULL COMMENT 'unit penempatan peserta setelah disetujui',
  CONSTRAINT fk_pp_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_pp_unit FOREIGN KEY (unit_id) REFERENCES unit_penempatan(id) ON DELETE SET NULL,
  INDEX idx_pp_pj (pengajuan_id)
) ENGINE=InnoDB;

CREATE TABLE pengajuan_pkl (
  pengajuan_id   INT UNSIGNED PRIMARY KEY,
  jenjang        ENUM('smk','d3','d4','s1','s2','lainnya') NOT NULL DEFAULT 's1',
  unit_diminta_id SMALLINT UNSIGNED NULL COMMENT 'preferensi pemohon; keputusan akhir di penempatan',
  butuh_pendampingan_hakim TINYINT(1) NOT NULL DEFAULT 0,
  bidang_pendampingan VARCHAR(150) NULL,
  CONSTRAINT fk_ppkl_pj   FOREIGN KEY (pengajuan_id)    REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_ppkl_unit FOREIGN KEY (unit_diminta_id) REFERENCES unit_penempatan(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pengajuan_skripsi (
  pengajuan_id      INT UNSIGNED PRIMARY KEY,
  bidang_id         SMALLINT UNSIGNED NULL,
  jenjang           ENUM('d3','d4','s1','s2','s3') NOT NULL DEFAULT 's1',
  rumusan_masalah   TEXT NULL,
  metode_penelitian VARCHAR(150) NULL,
  dosen_pembimbing  VARCHAR(150) NULL,
  hakim_diminta_id  INT UNSIGNED NULL,
  CONSTRAINT fk_psk_pj     FOREIGN KEY (pengajuan_id)     REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_psk_bidang FOREIGN KEY (bidang_id)        REFERENCES bidang_hukum(id) ON DELETE SET NULL,
  CONSTRAINT fk_psk_hakim  FOREIGN KEY (hakim_diminta_id) REFERENCES hakim(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pengajuan_riset (
  pengajuan_id      INT UNSIGNED PRIMARY KEY,
  bidang_penelitian VARCHAR(150) NULL,
  jenjang           ENUM('d3','d4','s1','s2','s3','lainnya') NOT NULL DEFAULT 's1',
  rumusan_masalah   TEXT NULL,
  metode_penelitian VARCHAR(150) NULL,
  CONSTRAINT fk_pr_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pengajuan_narasumber (
  pengajuan_id     INT UNSIGNED PRIMARY KEY,
  nama_acara       VARCHAR(200) NOT NULL,
  tema             VARCHAR(200) NULL,
  waktu_mulai      TIME NULL,
  waktu_selesai    TIME NULL,
  lokasi           VARCHAR(200) NULL,
  perkiraan_audiens SMALLINT UNSIGNED NULL,
  hakim_diminta_id INT UNSIGNED NULL,
  CONSTRAINT fk_pns_pj    FOREIGN KEY (pengajuan_id)     REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_pns_hakim FOREIGN KEY (hakim_diminta_id) REFERENCES hakim(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- File: surat pengantar/permohonan, proposal, identitas, dst.
-- File fisik disimpan di storage/uploads, DB hanya metadata.
CREATE TABLE pengajuan_dokumen (
  id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id  INT UNSIGNED NOT NULL,
  jenis         ENUM('surat_pengantar','surat_balasan','proposal','identitas','surat_tugas','sertifikat','lainnya') NOT NULL,
  nama_asli     VARCHAR(255) NOT NULL,
  path          VARCHAR(255) NOT NULL COMMENT 'relatif terhadap storage/uploads',
  mime          VARCHAR(100) NOT NULL,
  ukuran_byte   INT UNSIGNED NOT NULL,
  diunggah_oleh INT UNSIGNED NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pd_pj   FOREIGN KEY (pengajuan_id)  REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_pd_user FOREIGN KEY (diunggah_oleh) REFERENCES users(id),
  INDEX idx_pd_pj (pengajuan_id)
) ENGINE=InnoDB;

CREATE TABLE surat_balasan (
  pengajuan_id INT UNSIGNED PRIMARY KEY,
  nomor_surat  VARCHAR(60) NOT NULL UNIQUE,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sb_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. TAHAPAN ALUR
-- ---------------------------------------------------------------------
-- Tahap 1 - HUKUM: riwayat keputusan (boleh berkali-kali, mis. proses > setuju).
CREATE TABLE verifikasi_hukum (
  id             INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id   INT UNSIGNED NOT NULL,
  verifikator_id INT UNSIGNED NOT NULL,
  keputusan      ENUM('setuju','proses','tolak') NOT NULL,
  catatan        TEXT NULL COMMENT 'wajib diisi bila tolak/proses (divalidasi di aplikasi)',
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vh_pj   FOREIGN KEY (pengajuan_id)   REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_vh_user FOREIGN KEY (verifikator_id) REFERENCES users(id),
  INDEX idx_vh_pj (pengajuan_id)
) ENGINE=InnoDB;

-- Tahap 2 - KEPEGAWAIAN (role kesekretariatan): penempatan unit. Satu pengajuan boleh dipecah ke beberapa unit.
CREATE TABLE penempatan (
  id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id    INT UNSIGNED NOT NULL,
  unit_id         SMALLINT UNSIGNED NOT NULL,
  jumlah_peserta  SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  tgl_mulai       DATE NOT NULL,
  tgl_selesai     DATE NOT NULL,
  ditetapkan_oleh INT UNSIGNED NOT NULL,
  catatan         TEXT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_penempatan (pengajuan_id, unit_id),
  CONSTRAINT fk_pn_pj   FOREIGN KEY (pengajuan_id)    REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_pn_unit FOREIGN KEY (unit_id)         REFERENCES unit_penempatan(id),
  CONSTRAINT fk_pn_user FOREIGN KEY (ditetapkan_oleh) REFERENCES users(id),
  CONSTRAINT chk_pn_tgl CHECK (tgl_selesai >= tgl_mulai),
  INDEX idx_pn_unit_tgl (unit_id, tgl_mulai, tgl_selesai)
) ENGINE=InnoDB;

-- Tahap 3 - HAKIM: penerima info / penunjukan (pembimbing skripsi, narasumber, pendamping PKL).
CREATE TABLE penugasan_hakim (
  id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id  INT UNSIGNED NOT NULL,
  hakim_id      INT UNSIGNED NOT NULL,
  peran         ENUM('pembimbing','narasumber','pemateri','pendamping_pkl','informasi') NOT NULL
                COMMENT "'informasi' = hakim hanya diberi tahu ada pemagang di unitnya",
  status        ENUM('menunggu_konfirmasi','dikonfirmasi','ditolak','dilaksanakan','dibatalkan')
                NOT NULL DEFAULT 'menunggu_konfirmasi',
  ditunjuk_oleh INT UNSIGNED NOT NULL,
  catatan       VARCHAR(255) NULL,
  dibaca_at     DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pt (pengajuan_id, hakim_id, peran),
  CONSTRAINT fk_pt_pj    FOREIGN KEY (pengajuan_id)  REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_pt_hakim FOREIGN KEY (hakim_id)      REFERENCES hakim(id),
  CONSTRAINT fk_pt_user  FOREIGN KEY (ditunjuk_oleh) REFERENCES users(id),
  INDEX idx_pt_hakim_status (hakim_id, status)
) ENGINE=InnoDB;

CREATE TABLE chat_hakim_pesan (
  id              BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id    INT UNSIGNED NOT NULL,
  hakim_id        INT UNSIGNED NOT NULL,
  pengirim_user_id INT UNSIGNED NULL,
  isi             TEXT NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_chp_pengajuan FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_chp_hakim FOREIGN KEY (hakim_id) REFERENCES hakim(id),
  CONSTRAINT fk_chp_pengirim FOREIGN KEY (pengirim_user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_chp_percakapan (pengajuan_id, hakim_id, id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. PENDUKUNG: AUDIT, NOTIFIKASI, INFORMASI BERANDA
-- ---------------------------------------------------------------------
CREATE TABLE riwayat_status (
  id           BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  pengajuan_id INT UNSIGNED NOT NULL,
  dari_status  VARCHAR(30) NULL,
  ke_status    VARCHAR(30) NOT NULL,
  oleh_user_id INT UNSIGNED NULL,
  catatan      VARCHAR(255) NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rs_pj   FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE,
  CONSTRAINT fk_rs_user FOREIGN KEY (oleh_user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_rs_pj (pengajuan_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE notifikasi (
  id           BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id      INT UNSIGNED NOT NULL,
  pengajuan_id INT UNSIGNED NULL,
  judul        VARCHAR(150) NOT NULL,
  pesan        VARCHAR(255) NULL,
  dibaca_at    DATETIME NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_nt_user FOREIGN KEY (user_id)      REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_nt_pj   FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE,
  INDEX idx_nt_user (user_id, dibaca_at)
) ENGINE=InnoDB;

-- Pengumuman di Beranda ("Informasi Terbaru").
CREATE TABLE informasi (
  id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  judul       VARCHAR(200) NOT NULL,
  isi         TEXT NULL,
  kategori    ENUM('pkl_magang','skripsi_ta','narasumber','umum') NOT NULL DEFAULT 'umum',
  terbit_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dibuat_oleh INT UNSIGNED NULL,
  CONSTRAINT fk_inf_user FOREIGN KEY (dibuat_oleh) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_inf_terbit (terbit_at)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. VIEW: kuota & keterisian per unit per bulan
--    (tabel "Kuota PKL/Magang Bulan Ini" di Beranda dan halaman PKL)
--    Terisi = total peserta penempatan yang rentang tanggalnya beririsan dengan bulan itu.
-- ---------------------------------------------------------------------
CREATE VIEW v_kuota_unit AS
SELECT t.unit_id, t.unit, t.periode, t.kuota, t.terisi,
       GREATEST(CAST(t.kuota AS SIGNED) - CAST(t.terisi AS SIGNED), 0) AS sisa,
       IF(t.terisi >= t.kuota, 'Penuh', 'Tersedia') AS ketersediaan
FROM (
  SELECT k.unit_id, u.nama AS unit, k.periode, k.kuota,
         COALESCE(SUM(pn.jumlah_peserta), 0) AS terisi
  FROM kuota_unit k
  JOIN unit_penempatan u ON u.id = k.unit_id
  LEFT JOIN penempatan pn
         ON pn.unit_id = k.unit_id
        AND pn.tgl_mulai   <= LAST_DAY(k.periode)
        AND pn.tgl_selesai >= k.periode
        AND EXISTS (SELECT 1 FROM pengajuan pj
                    WHERE pj.id = pn.pengajuan_id
                      AND pj.status IN ('ditempatkan','berjalan','selesai'))
  GROUP BY k.unit_id, u.nama, k.periode, k.kuota
) t;
