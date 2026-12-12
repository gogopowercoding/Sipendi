ALTER TABLE pengajuan_pkl
  ADD COLUMN butuh_pendampingan_hakim TINYINT(1) NOT NULL DEFAULT 0
    AFTER unit_diminta_id,
  ADD COLUMN bidang_pendampingan VARCHAR(150) NULL
    AFTER butuh_pendampingan_hakim;
