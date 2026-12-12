# SIPENDI — kerangka awal

Kerangka PHP native (PHP 8.1+) dengan pola MVC sederhana dan MySQL. Layanan PKL/Magang menyediakan informasi, kuota bulanan, formulir pengajuan daring, unggah surat pengantar, serta pemantauan status. Dashboard operasional Hukum dan Kesekretariatan menyediakan verifikasi, penempatan, dan surat balasan.

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\sipendi`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, lalu impor `schema.sql` untuk membuat database dan tabel. Skema ini untuk database baru; impor ulang bukan mekanisme migrasi.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial MySQL.
5. Jalankan `composer install` untuk memasang pustaka pembuat PDF.
6. Buka `http://localhost/sipendi/`.
7. Opsional: untuk data awal, buat hash dengan `php -r "echo password_hash('kata-sandi-demo', PASSWORD_DEFAULT);"`; ganti placeholder `__PASSWORD_HASH__` di `seed.sql`, lalu impor file tersebut. Seed hanya untuk database kosong/lokal. Role yang tersedia: `pemohon`, `hukum`, `kesekretariatan`, dan `hakim`.

Untuk database lama yang sudah berisi data, jangan impor ulang `schema.sql`; jalankan migrasi yang belum diterapkan berurutan: `migrations/20261202_pengajuan_tamu.sql`, `migration_20261202_penempatan_per_peserta.sql`, `migrations/20261203_surat_balasan.sql`, `migrations/20261206_pengajuan_riset.sql`, `migrations/20261206_hukum_records.sql`, `migrations/20261212_chat_hakim.sql`, lalu `migrations/20261212_pkl_hakim_mentorship.sql`.

PHP harus mengaktifkan ekstensi `pdo_mysql` dan `fileinfo`. Folder `storage/uploads` menyimpan dokumen, sedangkan aset kop/tanda tangan/stempel resmi opsional disimpan di `storage/official-assets` dan diatur melalui `.env`. Tanpa aset pejabat yang disahkan, PDF dibuat dengan placeholder tanda tangan/stempel.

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
migrations/                 # Migrasi data-preserving untuk database lama
index.php                  # Entry point publik XAMPP
schema.sql                 # Skema MySQL
```

## Skema dan alur

- `roles`, `users`, `profil_pemohon`: akun, empat role, dan data diri pemohon.
- `pengajuan` dan tabel detail `pengajuan_pkl`, `pengajuan_riset`, `pengajuan_skripsi`, `pengajuan_narasumber`: pengajuan tiap layanan.
- `pengajuan_pemohon_tamu`: data pemohon tanpa akun dan hash kode akses sampai akun diklaim.
- `pengajuan_dokumen`: metadata surat pengantar dan dokumen pendukung.
- `surat_balasan`: nomor dan status penerbitan surat balasan PKL/Magang; PDF tersimpan sebagai dokumen privat.
- `verifikasi_hukum`: keputusan Bagian Hukum.
- `penempatan`, `kuota_unit`: penempatan oleh Kesekretariatan dan kuota.
- `penugasan_hakim`: informasi atau penugasan hakim.
- `chat_hakim_pesan`: riwayat pesan pribadi antara pemohon dan hakim yang ditugaskan pada pengajuan.
- `hukum_pelatihan_hakim`, `hukum_dokumentasi`: riwayat pelatihan dan arsip kegiatan Bagian Hukum.
- `riwayat_status`, `notifikasi`, `informasi`: jejak perubahan, pemberitahuan, dan konten beranda.

Pengajuan PKL/Magang bergerak dari `menunggu_verifikasi` oleh Hukum, ke `disetujui`, lalu `ditempatkan` oleh Kesekretariatan (kode role `kesekretariatan`). Periode PKL/Magang minimal satu bulan, dan semester pemohon dibatasi maksimal 16. Setelah Kesekretariatan menetapkan unit aktif untuk setiap peserta dan sistem memeriksa kuota, SIPENDI otomatis menerbitkan PDF surat balasan. Kesekretariatan memperbarui status PKL/Magang menjadi `berjalan` atau `selesai` dari menu Jadwal Penempatan. Untuk Riset, Skripsi/TA, dan Narasumber, Hukum menugaskan Hakim setelah menyetujui pengajuan; penugasan berstatus menunggu sampai Hakim menerima atau menolaknya. Keputusan Hakim dikirim sebagai notifikasi kepada petugas Hukum yang menunjuk. Setelah Hakim menerima, Hukum dapat mengunggah surat tugas PDF dan memperbarui status kegiatan dari menu Manajemen Kegiatan; Hakim terkait mendapat notifikasi saat surat tugas tersedia. Hukum membuka PDF pengajuan langsung di tab browser baru; penampil PDF browser menyediakan tombol unduh. Hukum menyetujui atau menolak pengajuan; catatan wajib diisi untuk penolakan.

Pengajuan PKL/Magang dengan preferensi unit Pidana, Perdata, PHI, atau Tipikor otomatis meminta pendampingan hakim; pemohon tidak perlu memilih atau mengisi bidang pendampingan di formulir. Setelah pengajuan disetujui dan penempatan ditetapkan, Bagian Hukum menunjuk hakim dengan peran `pendamping_pkl`; hakim mengonfirmasi penugasan dan hasilnya tampil pada cek status pemohon.

Penunjukan hakim untuk layanan non-PKL menunggu konfirmasi Hakim. Hakim dapat menerima atau menolak dari menu Pengajuan Terkait; status tanggapan ditampilkan kembali pada halaman Penunjukkan Hakim. Berkas yang terkait dengan penugasan dapat dibuka oleh Hakim yang ditunjuk. Pengelolaan arsip pelatihan dan dokumentasi Bagian Hukum memerlukan migrasi `20261206_hukum_records.sql` pada database lama.

Pemohon dan Hakim dapat berkomunikasi melalui menu Chat Hakim / Chat Pemohon. Percakapan terikat pada pengajuan dan hanya dapat dibuka oleh pemohon pemilik pengajuan serta Hakim yang memiliki penugasan aktif; penugasan yang ditolak/dibatalkan dan pengajuan yang ditolak/dibatalkan tidak dapat mengakses chat. Pesan teks dibatasi 4.000 karakter.

Untuk PKL/Magang, nomor pengajuan dan kode akses acak 12 karakter ditampilkan satu kali dalam pop-up setelah formulir dikirim. Kode disimpan dalam bentuk hash. Pemohon menggunakan nomor pengajuan dan kode tersebut untuk memantau status, lalu membuat akun setelah Hukum menyetujui permohonan.

Saat Kesekretariatan menetapkan penempatan PKL/Magang, SIPENDI membuat PDF surat balasan privat. Pemohon berakun menerima notifikasi dan tautan unduhan di dashboard; pendaftar tamu dapat mengakses dokumen setelah pengajuan diklaim saat membuat akun. Nomor surat otomatis memakai format `SIPENDI/PKL/{tahun}/{id-pengajuan}`. Aset resmi opsional harus berada di `storage/official-assets`; nama/jabatan pejabat diatur melalui `.env`.

## Rute awal

- `index.php?page=home` — Beranda
- `index.php?page=pkl` — PKL / Magang
- `index.php?page=riset` — Penelitian / Riset
- `index.php?page=skripsi` — Skripsi / Tugas Akhir
- `index.php?page=narasumber` — Narasumber
- `index.php?page=login` — Masuk
- `index.php?page=cek-pengajuan` — Cek status pengajuan tamu
- `index.php?page=buat-akun-pemohon` — Buat akun setelah pengajuan disetujui
- `index.php?page=dashboard` — Dashboard sesuai role akun
- `index.php?page=chat-hakim` — Chat per pengajuan antara pemohon dan Hakim yang ditugaskan

Menu layanan membuka halaman terpisah dengan tampilan bersama: halaman informasi, formulir (`view=formulir`), dan status. PKL/Magang juga memiliki halaman kuota dan penempatan (`view=kuota`); kalender tersedia pada halaman yang sama. Pengunjung tanpa akun memeriksa status menggunakan nomor pengajuan dan kode akses melalui parameter `service`; pemohon berakun melihat daftar pengajuan per layanan (`view=status`).

Menu dashboard internal juga membuka halaman terpisah. Hakim menggunakan `view=jadwal`, `pengingat`, `dokumen`, `surat-tugas`, atau `pengajuan-terkait`; Kesekretariatan menggunakan `view=antrean`, `jadwal`, `dokumen`, `notifikasi`, atau `rekap`. Menu Bagian Hukum telah menggunakan rute terpisah untuk verifikasi, kegiatan, penunjukkan hakim, pelatihan, jadwal, laporan, dan dokumentasi. Dokumen pada menu Kesekretariatan dibatasi ke PKL/Magang; surat tugas dikelola Hukum setelah Hakim menerima penugasan.

Halaman layanan Penelitian/Riset, Skripsi/Tugas Akhir, dan Narasumber menyediakan ringkasan kegiatan, persyaratan, alur, FAQ, serta formulir pengajuan. Pengunjung dapat mengajukan tanpa login dengan mengisi data diri dan mengunggah surat permohonan; nomor pengajuan dan kode akses rahasia diberikan satu kali untuk pemantauan status. Skripsi/Riset juga meminta proposal atau ringkasan penelitian. Migrasi `20261206_pengajuan_riset.sql` menambahkan jenis dan tabel detail pengajuan Penelitian/Riset.

Halaman PKL/Magang menghubungkan menu informasi, kuota bulanan, kalender jadwal penempatan, persyaratan, formulir, alur proses, peserta aktif, panduan, dan FAQ. Pemohon dapat mengajukan tanpa login dengan mengisi data diri; nomor pengajuan dan kode akses rahasia diberikan satu kali. Setelah disetujui Bagian Hukum, pemohon dapat membuat akun menggunakan nomor dan kode tersebut. Kalender menandai rentang penempatan aktif; kapasitas kuota tetap dihitung per unit per bulan. Pengajuan yang menunggu belum memakai kuota, sedangkan penempatan yang sudah ditetapkan memakai kapasitasnya.

`index.php` sengaja tetap di root sebagai entry point publik Apache/XAMPP; file tersebut hanya memanggil bootstrap dan router. Komponen aplikasi berada di dalam `app/`. Folder controller dan view role memisahkan area akses, sementara pengecekan role dilakukan pada tiap controller. Layanan pengajuan dan transisi status tersedia di `app/Services/PengajuanService.php`; pengajuan tamu dan klaim akun tersedia untuk PKL/Magang, Penelitian/Riset, Skripsi/Tugas Akhir, dan Narasumber.
