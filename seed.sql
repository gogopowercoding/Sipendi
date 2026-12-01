-- Data awal SIPENDI. Jalankan SETELAH schema.sql
-- Ganti placeholder di bawah dengan hash bcrypt dari password_hash() PHP sebelum dijalankan.
-- Contoh: php -r "echo password_hash('kata-sandi-demo', PASSWORD_DEFAULT);"
USE sipendi;

INSERT INTO roles (kode, nama) VALUES
 ('pemohon','Tamu / Pemagang'),
 ('hukum','Bagian Hukum'),
 ('kesekretariatan','Kesekretariatan'),
 ('hakim','Hakim');

-- Tempel hash hasil password_hash() di sini sebelum menjalankan seed.
SET @pw = '$2y$10$Ehx55r30Y6PY.7TmUA/4QOwXj0ystDlkZRT5J6xUZvIjecem2v98i';

INSERT INTO users (role_id, nama, email, password_hash, no_hp) VALUES
 (1, 'Siti Nur Aisyah',            'pemohon@sipendi.test', @pw, '081234567890'),
 (2, 'Admin Bagian Hukum',         'hukum@sipendi.test',   @pw, NULL),
 (3, 'Admin Kesekretariatan',      'sekretariat@sipendi.test', @pw, NULL),
 (4, 'Dr. Ahmad Riza, S.H., M.H.', 'hakim@sipendi.test',   @pw, NULL);

INSERT INTO profil_pemohon (user_id, jenis_pemohon, no_identitas, institusi, fakultas, program_studi, semester)
VALUES (1, 'mahasiswa', '22/123456/HK/01234', 'Universitas Gadjah Mada', 'Hukum', 'Ilmu Hukum', 7);

INSERT INTO unit_penempatan (kode, nama) VALUES
 ('PIDANA','Pidana'), ('PERDATA','Perdata'), ('HUKUM','Hukum'), ('PHI','PHI'),
 ('TIPIKOR','Tipikor'), ('KORTALA','Kortala'), ('PTIP','PTIP'), ('UMUM','Umum'), ('KEUANGAN','Keuangan');

-- Kuota bulan berjalan (Desember 2026) + Januari 2027, mengikuti angka di desain
INSERT INTO kuota_unit (unit_id, periode, kuota)
SELECT u.id, p.periode, k.kuota
FROM unit_penempatan u
JOIN (SELECT 'PIDANA' kode,5 kuota UNION SELECT 'PERDATA',5 UNION SELECT 'HUKUM',3
      UNION SELECT 'PHI',2 UNION SELECT 'TIPIKOR',2 UNION SELECT 'KORTALA',3
      UNION SELECT 'PTIP',2 UNION SELECT 'UMUM',3 UNION SELECT 'KEUANGAN',2) k ON k.kode = u.kode
CROSS JOIN (SELECT '2026-12-01' periode UNION SELECT '2027-01-01') p;

INSERT INTO bidang_hukum (nama) VALUES
 ('Hukum Pidana'), ('Hukum Perdata'), ('Hukum Tata Usaha Negara'),
 ('Hukum Ketenagakerjaan'), ('Hukum Acara Peradilan'), ('Mediasi'), ('Etika Profesi');

INSERT INTO hakim (user_id, unit_id, nama_lengkap, nip, jabatan, bio) VALUES
 (4,    1, 'Dr. Ahmad Riza, S.H., M.H.', '197501012000031001', 'Hakim', 'Hakim bidang pidana.'),
 (NULL, 2, 'Dewi Lestari, S.H., M.H.',   '198003152005012002', 'Hakim', 'Hakim bidang perdata dan mediasi.'),
 (NULL, 1, 'Rizky Pratama, S.H.',        '198507202010011003', 'Hakim', 'Hakim pidana, restorative justice.');

INSERT INTO hakim_bidang (hakim_id, bidang_id) VALUES (1,1),(1,7),(2,2),(2,6),(3,1),(3,7);

INSERT INTO informasi (judul, kategori, terbit_at, dibuat_oleh) VALUES
 ('Pembukaan Pengajuan PKL/Magang Periode Januari 2027', 'pkl_magang', '2026-11-28 08:00:00', 2),
 ('Persyaratan dan Format Surat Permohonan PKL/Magang', 'pkl_magang', '2026-11-25 08:00:00', 2),
 ('Penerimaan Pengajuan Penelitian dan Skripsi/Tugas Akhir', 'skripsi_ta', '2026-11-20 08:00:00', 2),
 ('Pengumuman Kuota PKL/Magang Bulan Desember 2026', 'pkl_magang', '2026-12-01 08:00:00', 2);
