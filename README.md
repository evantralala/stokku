# Stokku

Aplikasi web manajemen stok bahan baku untuk usaha kuliner dengan **satu gudang pusat dan banyak cabang**.
Mencatat barang masuk dari supplier, permintaan cabang, persetujuan, kiriman, barang rusak, stock opname, dan
penjualan harian, lalu memakai resep menu untuk mendeteksi selisih, kecurangan, dan pemborosan bahan sedini mungkin.
Tampilan dirancang untuk HP lebih dulu (mobile-first) dan bisa dipasang sebagai aplikasi (PWA).

> **English summary.** Stokku is a mobile-first inventory system for multi-branch F&B businesses, built with
> Laravel 12. It covers the whole flow from supplier purchases to central-warehouse approval, branch requests,
> blind-count deliveries, stock opname, daily sales with recipe-based consumption, Excel import/export with typo
> detection, PDF documents, dashboards, in-app and web push notifications, and a nightly email report.
> 570 automated tests.

Dikembangkan untuk usaha kuliner yang sedang berjalan. Repositori publik ini memakai nama, logo, dan data contoh;
identitas usaha aslinya tidak disertakan.

| | |
|---|---|
| ![Dashboard Admin Utama](docs/tangkapan/dasbor-admin-utama.png) | ![Stok semua lokasi](docs/tangkapan/stok-semua-lokasi.png) |

| Masuk | Dashboard cabang | Persetujuan |
|---|---|---|
| ![Halaman masuk](docs/tangkapan/login.png) | ![Dashboard cabang](docs/tangkapan/dasbor-cabang-hp.png) | ![Persetujuan](docs/tangkapan/persetujuan-hp.png) |

## Fitur utama

- **Tiga peran** dengan menu dan hak akses berbeda: Admin Utama, Admin Pusat (gudang), Admin Cabang. Hak akses
  Admin Pusat dan Admin Cabang diatur per menu, dan beberapa menu Admin Utama bisa dibagikan ke Admin Pusat.
- **Alur barang lengkap**: barang masuk → persetujuan → kiriman ke cabang → penerimaan buta (cabang menghitung
  tanpa melihat jumlah kiriman) → penjualan harian yang memotong stok sesuai resep.
- **Kiriman antarcabang dan retur** ke Gudang Pusat, lengkap dengan surat jalan.
- **Permintaan otomatis** untuk bahan cabang yang di bawah minimum, dan **tolak otomatis** bila melewati batas waktu.
- **Persetujuan** per dokumen, dengan penanda "wajar" sehingga dokumen yang wajar bisa disetujui sekaligus.
- **Stock opname** dengan stok dikunci selama penghitungan; selisih dinilai wajar/tidak terhadap toleransi bahan.
  Lembar opname bisa diunduh, dan hasil hitung bisa diimpor dari Excel.
- **Perkiraan stok** saat mencatat penjualan: sisa stok tiap bahan dihitung dari resep sebelum disimpan.
- **Libur cabang**: tanggal libur tidak diingatkan sebagai "penjualan belum dicatat".
- **Peringatan dini** dan **lampu stok** (habis, menipis, aman) per lokasi dan per kategori.
- **Impor Excel universal**: kolom dikenali dari banyak sinonim, salah ketik ditanyakan ("Maksudnya …?"),
  jumlah pintar (`2x10 kg`, `500 gram`), pratinjau sebelum disimpan; templat Excel siap isi untuk tiap data, dan
  **Impor Sekaligus** untuk semua data awal dalam satu file.
- **Ekspor Excel dan PDF**: laporan (stok, penjualan, kategori, selisih, rusak), daftar transaksi per periode,
  riwayat stok per hari, dokumen transaksi, surat jalan, dan lembar opname.
- **Email laporan harian pukul 23.59** per akun: pilih isi laporan sesuai peran, hingga 10 alamat tujuan, ringkasan
  di badan email dan detail di lampiran Excel. Laporan yang belum terkirim dikirim susulan pukul 00.10.
- **Notifikasi** di lonceng aplikasi, dan **notifikasi HP** (Web Push) yang dinyalakan tiap pengguna di menu Akun.
- **Dashboard dan grafik** pergerakan stok, kondisi stok, dan penjualan.
- **Pembaruan otomatis** tanpa WebSocket (cocok untuk shared hosting) dan **PWA** yang bisa dipasang di HP.
- **Foto profil** per akun, diatur sendiri di menu Akun; tanpa foto tampil inisial nama.
- **Pindah Gudang Pusat** dalam satu langkah, dengan stok, Admin Pusat, dan stok minimum ikut pindah.
- **Pengaturan** angka aturan, identitas usaha (nama dan logo bisa diganti), saklar fitur, hak akses per peran,
  periode buku (tutup buku dengan arsip Excel dan cadangan database), dan log perubahan.
- **Bantuan** di dalam aplikasi, berisi petunjuk sesuai peran.

## Peran pengguna

| Peran | Tugas utama |
|---|---|
| Admin Utama | Data master, persetujuan, kiriman, pantauan stok semua lokasi, peringatan dini, laporan dan ekspor, Pengaturan (angka aturan, identitas usaha, fitur, nyala/mati akun, hak akses per peran, periode buku) |
| Admin Pusat | Barang masuk dari supplier, kiriman ke cabang, terima retur dari cabang, barang rusak, stock opname gudang, libur cabang; menu Admin Utama yang dibagikan kepadanya |
| Admin Cabang | Penjualan harian, terima barang (hitung buta), permintaan, kirim barang ke cabang lain atau retur ke pusat, barang rusak, stock opname cabang, libur |

## Alur barang

```
Supplier ──barang masuk──▶ Gudang Pusat ──kiriman──▶ Cabang ──penjualan harian──▶ pemakaian dapur
              │ (disetujui Admin Utama)  │ (stok pusat        │ (hitung buta,
              ▼                          ▼  langsung keluar)  ▼  stok cabang masuk)
         stok pusat +               permintaan cabang     barang rusak / opname
                                    (disetujui Admin      (disetujui Admin
                                     Utama, dibuat         Utama)
                                     otomatis bila di
                                     bawah minimum)

Cabang ──kirim barang──▶ cabang lain atau Gudang Pusat (retur), diterima dengan hitung buta
```

## Teknologi

- **Laravel 12**, PHP 8.2, MySQL / MariaDB
- Blade, **Tailwind CSS v4**, Vite, JavaScript tanpa framework
- **PhpSpreadsheet** untuk Excel; pembuat PDF dan Web Push (VAPID) ditulis sendiri, tanpa pustaka tambahan
- PHPUnit: 570 pengujian otomatis dalam 90 berkas di `tests/Feature`

## Arsitektur singkat

- Semua perubahan stok lewat satu pintu, `App\Services\StokService`, di dalam `DB::transaction()` dengan
  `lockForUpdate()`. Setiap perubahan tercatat di buku besar `stok_mutasi` (tidak pernah diubah atau dihapus);
  saldo terkini di `stok_saldo`.
- Logika bisnis di `app/Services`, validasi di `app/Http/Requests`, controller tipis per peran.
- Data master yang sudah dipakai transaksi hanya dinonaktifkan, tidak dihapus.
- Resep berversi menurut tanggal berlaku; penjualan menyalin resep yang berlaku di tanggalnya.

```
app/Services                     logika bisnis: StokService (satu-satunya pintu perubahan stok),
                                 Permintaan, Persetujuan, Kiriman, BarangMasuk/Keluar, Opname,
                                 Penjualan, Pantauan, PeringatanDini, Notifikasi, Push, Laporan,
                                 LaporanHarian, PeriodeBuku, PindahGudangPusat
app/Services/Impor               impor dan ekspor Excel per jenis data, Impor Sekaligus, kamus sinonim kolom
app/Http/Controllers/{AdminUtama,Pusat,Cabang}  controller per peran
app/Http/Controllers/Concerns    halaman yang sama untuk pusat dan cabang (barang keluar, opname, stok)
app/Http/Requests                validasi form
app/Models                       model Eloquent (konstanta status dan label ada di modelnya)
app/Support                      format angka Indonesia, nomor dokumen, periode, pembaca jumlah pintar,
                                 penulis PDF (DokumenPdf), kunci Web Push (KriptoPush)
app/Console/Commands             perintah artisan (lihat Tugas terjadwal)
app/View                         daftar menu sidebar dan helper komponen form
config/stokku.php                akun Admin Utama awal, jeda pembaruan otomatis, paksa HTTPS, kunci Web Push
resources/views/components       komponen Blade (form, master, kartu, dialog, dll.)
resources/css, resources/js      gaya dan skrip lewat Vite
lang/id                          pesan validasi berbahasa Indonesia
tests/Feature                    pengujian otomatis per modul
```

## Menjalankan di komputer sendiri

Kebutuhan: PHP 8.2+ (ekstensi `zip` dan `gd`), Composer 2, MySQL/MariaDB, Node.js 20+.

> Di XAMPP, buka `C:\xampp\php\php.ini` lalu pastikan baris `extension=gd` dan `extension=zip` **tidak** diawali `;`.
> Mulai ulang Apache setelah mengubahnya.

```bash
git clone https://github.com/evantralala/stokku.git
cd stokku
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database kosong `stokku` (collation `utf8mb4_unicode_ci`), sesuaikan `DB_*` di `.env`, lalu isi akun Admin Utama
dengan nilai Anda sendiri:

```env
ADMIN_UTAMA_NAMA="Nama Admin"
ADMIN_UTAMA_USERNAME=admin
ADMIN_UTAMA_PASSWORD=isi-sandi-minimal-8-karakter
```

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://localhost:8000` dan masuk dengan `ADMIN_UTAMA_USERNAME` dan `ADMIN_UTAMA_PASSWORD` dari `.env`.
Bila `ADMIN_UTAMA_NAMA` kosong dipakai "Admin Utama", bila `ADMIN_UTAMA_USERNAME` kosong dipakai `admin`, dan bila
`ADMIN_UTAMA_PASSWORD` kosong atau kurang dari 8 karakter, seeder membuat sandi acak dan menampilkannya sekali di
terminal. Segera ganti password lewat menu **Akun** setelah login pertama.

Seeder hanya membuat akun Admin Utama dan pengaturan bawaan; lokasi, bahan, menu, dan pengguna lain diisi lewat
aplikasi atau templat Excel. `php artisan db:seed` aman dijalankan ulang: akun yang sudah ada tidak diubah, dan bila
tidak ada Admin Utama aktif, akun dari `.env` dibuat atau dipulihkan. Database juga bisa diisi dengan mengimpor
`database_stok.sql` lewat phpMyAdmin; saat halaman masuk dibuka dan belum ada Admin Utama, akun dibuat otomatis dari
`.env` (dengan syarat `ADMIN_UTAMA_PASSWORD` minimal 8 karakter).

Saat mengembangkan, jalankan tiga terminal: `php artisan serve`, `npm run dev`, dan `php artisan schedule:work`.

### Paket data awal

Folder [`paket-data-awal/`](paket-data-awal) berisi data untuk usaha kuliner rekaan: 3 lokasi (Gudang Pusat, Cabang
Jati, Cabang Kenanga), 22 bahan, 8 menu dengan resep, stok minimum, stok awal, dan penjualan satu hari untuk dua cabang.

Cara tercepat: login Admin Utama, **Dashboard → Impor Sekaligus**, pilih **Ganti**, unggah
`00-data-awal-sekaligus.xlsx` (atau `00-data-awal-satu-lembar.xlsx`), cek hasilnya, lalu Simpan. File ini berisi
lokasi, satuan, bahan, menu, resep, stok minimum, dan stok awal. Akun Admin Cabang dan penjualan harian
(`11-…` dan `12-…`) diisi sesudahnya. Langkah lengkap dan cara bertahap per file ada di
[`00-BACA-DULU.txt`](paket-data-awal/00-BACA-DULU.txt).

### Urutan pengisian manual (login Admin Utama)

1. **Lokasi**: satu Gudang Pusat dan semua cabang.
2. **Kategori bahan** dan **Satuan**, lalu **Bahan baku** (satuan dasar, satuan beli, isi, toleransi).
3. **Stok minimum** per lokasi.
4. **Kategori menu**, **Menu & resep**.
5. **Pengguna**: Admin Pusat dan Admin Cabang.
6. **Pengaturan**: batas waktu persetujuan, jam permintaan otomatis, ambang stok menipis.
7. Isi stok awal tiap lokasi lewat **Stok → Perbarui lewat Excel** (isi kolom stok sebenarnya), atau lewat
   **Barang masuk** untuk Gudang Pusat dan **Stock opname** untuk cabang yang sudah berjalan.

### Membuka dari HP (satu jaringan WiFi)

1. Cari IP laptop dengan `ipconfig` (lihat **IPv4 Address**, mis. `192.168.1.10`).
2. Jalankan `php artisan serve --host=0.0.0.0 --port=8000`.
3. Buka `http://192.168.1.10:8000` di HP.
4. Bila tidak bisa dibuka, izinkan `php.exe` di Windows Defender Firewall untuk jaringan Private.

## Tugas terjadwal

`php artisan schedule:work` (lokal) atau cron `schedule:run` tiap menit (server) menjalankan permintaan otomatis,
tolak otomatis, dan email laporan harian. Tanpa cron, ketiganya tidak berjalan; fitur lain tetap normal. Jadwalnya
ada di `routes/console.php`.

| Perintah | Jadwal | Kegunaan |
|---|---|---|
| `permintaan:buat-otomatis` | tiap 5 menit, berjalan sekali sehari setelah jam di Pengaturan | Permintaan untuk bahan cabang di bawah minimum |
| `persetujuan:tolak-otomatis` | tiap 5 menit | Menolak barang permintaan yang melewati batas waktu persetujuan |
| `laporan:kirim-harian` | 23.59 | Email laporan harian sesuai pengaturan tiap akun di menu Akun |
| `laporan:kirim-harian --susulan` | 00.10 | Mengirim laporan kemarin yang belum terkirim |

Untuk mencoba tanpa menunggu: `php artisan permintaan:buat-otomatis --paksa` atau
`php artisan laporan:kirim-harian --ulang` (kirim lagi walau hari ini sudah terkirim).
Di Windows (XAMPP), gunakan Task Scheduler untuk menjalankan `php C:\path\ke\project\artisan schedule:run` setiap menit.

Pengiriman email memakai `MAIL_*` di `.env`. Bawaannya `MAIL_MAILER=log`, jadi email hanya ditulis ke
`storage/logs`; untuk benar-benar terkirim, isi SMTP seperti di `.env.production.example`. Tiap pengguna menyalakan
email dan mengatur alamat tujuannya di menu **Akun**, dan bisa mencoba dengan tombol **Kirim Sekarang**.

## Pembaruan otomatis, pasang di HP, dan notifikasi HP

- **Pembaruan otomatis:** halaman yang terbuka menanyakan penanda perubahan data ke `/segar/versi` setiap
  `JEDA_SEGAR_DETIK` detik (bawaan 10). Penanda berganti setiap ada data yang disimpan, lalu isi halaman dimuat ulang
  di latar, jadi perubahan dari pengguna lain tampil dalam hitungan detik. Berjalan di shared hosting biasa, tanpa VPS
  dan tanpa layanan luar. `0` mematikannya.
- **Pasang di HP (PWA):** manifest dari rute `/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, dan ikon di
  `public/img/ikon`. Di Chrome Android muncul tawaran Instal aplikasi; di iPhone lewat Bagikan → Tambah ke Layar Utama.
  Petunjuknya ada di menu **Akun**. Pemasangan hanya bisa di **HTTPS** (atau `localhost`). Data tidak disimpan di HP;
  tanpa internet yang tampil halaman "Tidak ada koneksi".
- **Notifikasi HP (Web Push):** buat kunci sekali per server dengan `php artisan push:buat-kunci` (ditulis langsung ke
  `VAPID_PUBLIC_KEY` dan `VAPID_PRIVATE_KEY` di `.env`; `--ganti` membuat kunci baru dan membuat semua perangkat perlu
  berlangganan ulang). Isi `VAPID_SUBJECT` dengan email atau alamat situs pengelola. Tiap pengguna menyalakannya di
  menu **Akun**. Bila kunci kosong, notifikasi HP mati dan notifikasi di lonceng tetap berjalan. Di iPhone, aplikasi
  harus dipasang ke Layar Utama dulu.
- **`PAKSA_HTTPS=true`** mengalihkan alamat `http://` ke `https://`. Nyalakan hanya di server yang sudah ber-SSL.

## Mengosongkan data dan periode baru

`php artisan migrate --seed` **tidak** menghapus data lama. `php artisan migrate:fresh --seed` membuat ulang seluruh
database, menghapus foto unggahan, lalu membuat akun Admin Utama dari `.env` (bila `ADMIN_UTAMA_PASSWORD` kosong,
sandi acak ditampilkan sekali di terminal). Tidak ada tombol reset di aplikasi.

Untuk awal periode baru, pakai **Pengaturan → Periode Buku → Mulai Periode Baru**: transaksi periode berjalan
diarsipkan ke Excel dan cadangan database (`.sql.gz` di `storage/app/private/cadangan`), lalu dihapus. Data master,
akun, pengaturan, dan log perubahan tetap, dan stok terakhir tiap lokasi menjadi stok awal periode baru.

**Pindah Gudang Pusat:** **Lokasi → Pindah Gudang Pusat** (Admin Utama), isi nama dan kode gudang baru, lalu
konfirmasi dengan password. Semua stok gudang lama dipindah lewat satu kiriman yang langsung diterima, Admin Pusat dan
stok minimum ikut pindah, lalu gudang lama dinonaktifkan dengan riwayat tetap tersimpan. Bahan yang stoknya minus
tidak ikut dipindah. Pemindahan ditolak selama masih ada stock opname, transaksi yang menunggu persetujuan atau
penerimaan, dokumen yang perlu diperbaiki, atau kiriman yang sedang menuju gudang lama.

## Perintah yang sering dipakai

| Perintah | Kegunaan |
|---|---|
| `php artisan migrate` | Menjalankan migration baru |
| `php artisan migrate:fresh --seed` | Membuat ulang semua tabel (**semua data hilang**), lalu membuat akun Admin Utama dari `.env` |
| `php artisan optimize:clear` | Membersihkan cache config, route, dan view |
| `php artisan push:buat-kunci` | Membuat kunci notifikasi HP (VAPID) di `.env` |
| `php artisan test` | Menjalankan pengujian otomatis |
| `npm run build` | Membuat aset untuk production |

## Deploy ke server

Panduan lengkap untuk shared hosting (Hostinger hPanel) ada di [docs/panduan-hosting.md](docs/panduan-hosting.md).
Ringkasnya:

1. Jalankan `deploy\buat-paket.bat` di laptop Windows → `deploy\stokku-rilis.zip` (aset sudah di-build, `vendor`
   produksi).
2. Ekstrak ke folder `stokku/` di luar `public_html`, salin isi `stokku/public/` ke `public_html/`, timpa
   `public_html/index.php` dengan `stokku/deploy/public_html/index.php`, dan salin
   `stokku/deploy/htaccess-folder-aplikasi` menjadi `stokku/.htaccess`.
3. Buat `.env` dari `.env.production.example`: `APP_DEBUG=false`, isi `APP_URL`, `APP_KEY`, `DB_*`, `MAIL_*`, dan
   `ADMIN_UTAMA_*`. `SESSION_SECURE_COOKIE=true` dan `PAKSA_HTTPS=true` hanya bila alamatnya sudah https.
4. Isi database: `php artisan migrate --force` lalu `php artisan db:seed --force` lewat SSH, atau impor
   `database_stok.sql` lewat phpMyAdmin.
5. Bila ada SSH, jalankan `php artisan push:buat-kunci` untuk notifikasi HP, lalu `php artisan optimize`.
6. Cron tiap menit:
   `/usr/bin/php /home/u123456789/domains/domain-anda.com/stokku/artisan schedule:run >> /dev/null 2>&1`.

Foto bahan baku, menu, dan profil dibaca lewat aplikasi, jadi `storage:link` tidak diperlukan. Foto
tersimpan di `storage/app/public/`; salin folder itu bila pindah server. Cadangan database lewat phpMyAdmin
(**Export**) atau fitur backup hosting.

## Aturan penting

- Gudang Pusat dikenali dari `cabang.jenis = 'pusat'`, bukan dari id atau kode.
- Data master yang sudah dipakai di transaksi tidak dihapus, cukup dinonaktifkan.
- Mutasi stok tidak pernah diubah atau dihapus; koreksi dicatat sebagai mutasi baru.
- Cabang menghitung kiriman tanpa melihat jumlah yang dikirim (penerimaan buta).
- Petugas opname tidak melihat stok sistem; selama opname, stok lokasi dikunci.
- Resep berversi menurut tanggal berlaku; penjualan menyalin resep yang berlaku di tanggalnya.

## Pembuat

Dibuat oleh **[evantralala](https://github.com/evantralala)** sebagai proyek magang, dengan bantuan asisten AI
Claude (Anthropic) untuk penulisan kode dan pengujian.
