-- Jalankan satu kali pada database SIPENDI yang sudah dibuat sebelum
-- penempatan per peserta tersedia.
USE sipendi;

ALTER TABLE pengajuan_peserta
  ADD COLUMN unit_id SMALLINT UNSIGNED NULL
    COMMENT 'unit penempatan peserta setelah disetujui',
  ADD CONSTRAINT fk_pp_unit
    FOREIGN KEY (unit_id) REFERENCES unit_penempatan(id) ON DELETE SET NULL;
