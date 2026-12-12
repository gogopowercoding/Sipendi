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
