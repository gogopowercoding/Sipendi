# SIPENDI — kerangka awal

Kerangka PHP native (PHP 8.1+) dengan pola MVC sederhana dan MySQL. Fokus awalnya adalah struktur database, autentikasi dasar, dashboard, dan pemisahan area berdasarkan role. Form pengajuan lengkap, unggah dokumen, pengelolaan kuota, dan halaman operasional masih menjadi tahap berikutnya.

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\sipendi`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, lalu impor `schema.sql` untuk membuat database dan tabel. Skema ini untuk database baru; impor ulang bukan mekanisme migrasi.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial MySQL.
5. Buka `http://localhost/sipendi/`.
6. Opsional: untuk data awal, buat hash dengan `php -r "echo password_hash('kata-sandi-demo', PASSWORD_DEFAULT);"`; ganti placeholder `__PASSWORD_HASH__` di `seed.sql`, lalu impor file tersebut. Seed hanya untuk database kosong/lokal. Role yang tersedia: `pemohon`, `hukum`, `kesekretariatan`, dan `hakim`.

PHP harus mengaktifkan ekstensi `pdo_mysql`. Folder `storage/uploads` digunakan kelak untuk dokumen; file dokumen tidak disimpan langsung di database.

## Struktur

```text
app/
  Controllers/
    Roles/                 # Controller terpisah untuk setiap role
  Core/                    # Auth, database, helper, renderer, dan router
  Models/                  # Akses data dashboard
  Services/                # Alur bisnis pengajuan
  Views/
    auth/
    home/
    roles/
      pemohon/
      hukum/
      kesekretariatan/
      hakim/
assets/                    # CSS
index.php                  # Entry point publik XAMPP
schema.sql                 # Skema MySQL
```

## Skema dan alur

- `roles`, `users`, `profil_pemohon`: akun, empat role, dan data diri pemohon.
- `pengajuan` dan tabel detail `pengajuan_pkl`, `pengajuan_skripsi`, `pengajuan_narasumber`: pengajuan tiap layanan.
- `pengajuan_dokumen`: metadata surat pengantar dan dokumen pendukung.
- `verifikasi_hukum`: keputusan Bagian Hukum.
- `penempatan`, `kuota_unit`: penempatan oleh Kesekretariatan dan kuota.
- `penugasan_hakim`: informasi atau penugasan hakim.
- `riwayat_status`, `notifikasi`, `informasi`: jejak perubahan, pemberitahuan, dan konten beranda.

Status utama bergerak dari `menunggu_verifikasi` oleh Hukum, ke `disetujui`, kemudian `ditempatkan` oleh Kesekretariatan. Setelah penempatan, hakim di unit terkait menerima informasi. Pengajuan Skripsi/TA dan Narasumber juga tercatat dalam tabel pengajuan yang sama dengan detail khusus pada tabel anaknya.

## Rute awal

- `index.php?page=home` — Beranda
- `index.php?page=pkl` — PKL / Magang
- `index.php?page=riset` — Penelitian / Riset
- `index.php?page=skripsi` — Skripsi / Tugas Akhir
- `index.php?page=narasumber` — Narasumber
- `index.php?page=login` — Masuk
- `index.php?page=dashboard` — Dashboard sesuai role akun

`index.php` sengaja tetap di root sebagai entry point publik Apache/XAMPP; file tersebut hanya memanggil bootstrap dan router. Komponen aplikasi berada di dalam `app/`. Folder controller dan view role memisahkan area akses, sementara pengecekan role dilakukan pada tiap controller. Layanan pengajuan dan transisi status awal tersedia di `app/Services/PengajuanService.php`, tetapi belum seluruhnya dihubungkan ke antarmuka.
