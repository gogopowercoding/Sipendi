ALTER TABLE pengajuan_dokumen
  MODIFY jenis ENUM('surat_pengantar','surat_balasan','proposal','identitas','surat_tugas','sertifikat','lainnya') NOT NULL;

CREATE TABLE surat_balasan (
  pengajuan_id INT UNSIGNED PRIMARY KEY,
  nomor_surat  VARCHAR(60) NOT NULL UNIQUE,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sb_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
