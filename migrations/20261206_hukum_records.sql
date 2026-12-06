CREATE TABLE IF NOT EXISTS hukum_pelatihan_hakim (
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

CREATE TABLE IF NOT EXISTS hukum_dokumentasi (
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
