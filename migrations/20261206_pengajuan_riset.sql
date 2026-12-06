ALTER TABLE pengajuan
  MODIFY jenis ENUM('pkl_magang','penelitian_riset','skripsi_ta','narasumber') NOT NULL;

CREATE TABLE pengajuan_riset (
  pengajuan_id      INT UNSIGNED PRIMARY KEY,
  bidang_penelitian VARCHAR(150) NULL,
  jenjang           ENUM('d3','d4','s1','s2','s3','lainnya') NOT NULL DEFAULT 's1',
  rumusan_masalah   TEXT NULL,
  metode_penelitian VARCHAR(150) NULL,
  CONSTRAINT fk_pr_pj FOREIGN KEY (pengajuan_id) REFERENCES pengajuan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
