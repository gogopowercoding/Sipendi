-- Data-preserving migration for existing SIPENDI databases.
ALTER TABLE pengajuan
  MODIFY pemohon_id INT UNSIGNED NULL COMMENT 'NULL selama pengajuan tamu belum diklaim';

ALTER TABLE pengajuan_dokumen
  MODIFY diunggah_oleh INT UNSIGNED NULL;

CREATE TABLE IF NOT EXISTS pengajuan_pemohon_tamu (
  pengajuan_id    INT UNSIGNED PRIMARY KEY,
  nama            VARCHAR(150) NOT NULL,
  email           VARCHAR(150) NOT NULL,
  no_hp           VARCHAR(20) NULL,
  jenis_pemohon   ENUM('mahasiswa','siswa','umum') NOT NULL,
  no_identitas    VARCHAR(30) NOT NULL,
  institusi       VARCHAR(150) NOT NULL,
  fakultas        VARCHAR(100) NULL,
  program_studi   VARCHAR(100) NULL,
  semester        TINYINT UNSIGNED NULL,
  alamat          TEXT NULL,
  kode_akses_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pjt_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
