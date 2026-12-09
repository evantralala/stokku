# Stokku

Aplikasi web manajemen stok bahan baku untuk usaha kuliner dengan **satu gudang pusat dan banyak cabang**.
Mencatat barang masuk dari supplier, permintaan cabang, persetujuan, kiriman, barang rusak, stock opname, dan
penjualan harian, lalu memakai resep menu untuk mendeteksi selisih, kecurangan, dan pemborosan bahan sedini mungkin.
Tampilan dirancang untuk HP lebih dulu (mobile-first) dan bisa dipasang sebagai aplikasi (PWA).

> **English summary.** Stokku is a mobile-first inventory system for multi-branch F&B businesses, built with
> Laravel 12. It covers the whole flow from supplier purchases to central-warehouse approval, branch requests,
> blind-count deliveries, stock opname, daily sales with recipe-based consumption, Excel import/export with typo
> detection, PDF documents, dashboards, and a nightly email report. 570 automated tests.

Dikembangkan untuk usaha kuliner yang sedang berjalan. Repositori publik ini memakai nama, logo, dan data contoh;
identitas usaha aslinya tidak disertakan.

| | |
|---|---|
| ![Dashboard Admin Utama](docs/tangkapan/dasbor-admin-utama.png) | ![Stok semua lokasi](docs/tangkapan/stok-semua-lokasi.png) |

| Masuk | Dashboard cabang | Persetujuan |
|---|---|---|
| ![Halaman masuk](docs/tangkapan/login.png) | ![Dashboard cabang](docs/tangkapan/dasbor-cabang-hp.png) | ![Persetujuan](docs/tangkapan/persetujuan-hp.png) |

## Fitur utama

- **Tiga peran** dengan menu dan hak akses berbeda: Admin Utama, Admin Pusat (gudang), Admin Cabang.
- **Alur barang lengkap**: barang masuk → persetujuan → kiriman ke cabang → penerimaan buta (cabang menghitung
  tanpa melihat jumlah kiriman) → penjualan harian yang memotong stok sesuai resep.
- **Permintaan otomatis** untuk bahan cabang yang di bawah minimum, dan **tolak otomatis** bila melewati batas waktu.
- **Stock opname** dengan stok dikunci selama penghitungan; selisih dinilai wajar/tidak terhadap toleransi bahan.
- **Peringatan dini** dan **lampu stok** (habis, menipis, aman) per lokasi dan per kategori.
- **Impor Excel universal**: kolom dikenali dari banyak sinonim, salah ketik ditanyakan ("Maksudnya …?"),
  jumlah pintar (`2x10 kg`, `500 gram`), pratinjau sebelum disimpan; templat Excel siap isi untuk tiap data.
- **Ekspor Excel dan PDF**: laporan, dokumen transaksi, riwayat stok per hari.
- **Email laporan harian pukul 23.59** per akun: pilih isi laporan sesuai peran, banyak alamat tujuan, lampiran Excel.
- **Dashboard dan grafik** pergerakan stok, kondisi stok, dan penjualan.
- **Pembaruan otomatis** tanpa WebSocket (cocok untuk shared hosting) dan **PWA** yang bisa dipasang di HP.
- **Foto profil** per akun, diatur sendiri di menu Akun; tanpa foto tampil inisial nama.
- **Pengaturan** angka aturan, identitas usaha (nama dan logo bisa diganti), saklar fitur, hak akses per peran,
  periode buku, dan log perubahan.

## Peran pengguna

| Peran | Tugas utama |
|---|---|
| Admin Utama | Data master, persetujuan, pantauan stok semua lokasi, peringatan dini, laporan dan ekspor Excel, Pengaturan (angka aturan, identitas usaha, fitur, nyala/mati akun, hak akses per peran, periode buku) |
| Admin Pusat | Barang masuk dari supplier, kiriman ke cabang, barang rusak, stock opname gudang |
| Admin Cabang | Penjualan harian, terima barang (hitung buta), permintaan, barang rusak, stock opname cabang |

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
```

## Teknologi

- **Laravel 12**, PHP 8.2, MySQL / MariaDB
- Blade, **Tailwind CSS v4**, Vite, JavaScript tanpa framework
- **PhpSpreadsheet** untuk Excel; pembuat PDF sendiri (tanpa pustaka PDF eksternal)
- PHPUnit: 570 pengujian otomatis (90 berkas pengujian fitur)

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
                                 Penjualan, Pantauan, PeringatanDini, Notifikasi, Laporan, Impor/Ekspor
app/Http/Controllers/{AdminUtama,Pusat,Cabang}  controller per peran
app/Http/Controllers/Concerns    halaman yang sama untuk pusat dan cabang (barang keluar, opname, stok)
app/Http/Requests                validasi form
app/Models                       model Eloquent (konstanta status dan label ada di modelnya)
app/Support                      format angka Indonesia, nomor dokumen, periode, pembaca jumlah pintar
app/View                         daftar menu sidebar dan helper komponen form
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

Buat database kosong `stokku` (collation `utf8mb4_unicode_ci`), sesuaikan `DB_*` di `.env`, lalu isi akun Admin Utama:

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

Buka `http://localhost:8000` dan masuk dengan `ADMIN_UTAMA_USERNAME` dari `.env`. Seeder hanya membuat akun Admin Utama
dan pengaturan bawaan; lokasi, bahan, menu, dan pengguna lain diisi lewat aplikasi atau templat Excel.
`php artisan db:seed` aman dijalankan ulang: akun yang sudah ada tidak diubah, dan bila tidak ada Admin Utama aktif,
akun dari `.env` dibuat atau dipulihkan. Segera ganti password lewat menu Akun saya setelah login pertama.

Saat mengembangkan, jalankan tiga terminal: `php artisan serve`, `npm run dev`, dan `php artisan schedule:work`.

### Paket data awal

Folder [`paket-data-awal/`](paket-data-awal) berisi data untuk usaha kuliner rekaan: 3 lokasi, 22 bahan, 8 menu dengan
resep, stok minimum, stok awal, dan penjualan satu hari. Cara tercepat: login Admin Utama, **Dashboard → Impor
Sekaligus**, pilih **Ganti**, unggah `00-data-awal-sekaligus.xlsx`, lalu Simpan. Cara bertahap per file ada di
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
tolak otomatis, dan email laporan harian. Tanpa cron, ketiganya tidak berjalan; fitur lain tetap normal.

| Perintah | Kegunaan |
|---|---|
| `permintaan:buat-otomatis` | Sekali sehari setelah jam di Pengaturan: permintaan untuk bahan cabang di bawah minimum |
| `persetujuan:tolak-otomatis` | Menolak barang permintaan yang melewati batas waktu persetujuan |

Untuk mencoba tanpa menunggu: `php artisan permintaan:buat-otomatis --paksa`.
Di Windows (XAMPP), gunakan Task Scheduler untuk menjalankan `php C:\path\ke\project\artisan schedule:run` setiap menit.

## Pembaruan otomatis dan pasang di HP

- **Pembaruan otomatis:** halaman yang terbuka menanyakan penanda perubahan data ke `/segar/versi` setiap
  `JEDA_SEGAR_DETIK` detik (bawaan 10). Penanda berganti setiap ada data yang disimpan, lalu isi halaman dimuat ulang
  di latar, jadi perubahan dari pengguna lain tampil dalam hitungan detik. Berjalan di shared hosting biasa, tanpa VPS
  dan tanpa layanan luar. `0` mematikannya.
- **Pasang di HP (PWA):** manifest dari rute `/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, dan ikon di
  `public/img/ikon`. Di Chrome Android muncul tawaran Instal aplikasi; di iPhone lewat Bagikan → Tambah ke Layar Utama.
  Pemasangan hanya bisa di **HTTPS** (atau `localhost`). Halaman dan data tidak disimpan di HP; tanpa internet yang
  tampil halaman "Tidak ada koneksi".

## Mengosongkan data dan periode baru

`php artisan migrate --seed` **tidak** menghapus data lama. `php artisan migrate:fresh --seed` membuat ulang seluruh
database, menghapus foto unggahan, lalu membuat akun Admin Utama dari `.env` (bila `ADMIN_UTAMA_PASSWORD` kosong,
sandi acak ditampilkan sekali di terminal). Tidak ada tombol reset di aplikasi. Untuk awal periode baru, pakai
**Pengaturan → Periode Buku → Mulai Periode Baru**.

**Pindah Gudang Pusat:** **Lokasi → Pindah Gudang Pusat** (Admin Utama). Semua stok gudang lama dipindah lewat satu
kiriman yang langsung diterima, Admin Pusat dan stok minimum ikut pindah, lalu gudang lama dinonaktifkan dengan riwayat
tetap tersimpan. Pemindahan ditolak selama masih ada stock opname, dokumen yang menunggu persetujuan atau perbaikan,
atau kiriman yang sedang menuju gudang lama.

## Perintah yang sering dipakai

| Perintah | Kegunaan |
|---|---|
| `php artisan migrate` | Menjalankan migration baru |
| `php artisan migrate:fresh --seed` | Membuat ulang semua tabel (**semua data hilang**), lalu membuat akun Admin Utama dari `.env` |
| `php artisan optimize:clear` | Membersihkan cache config, route, dan view |
| `php artisan test` | Menjalankan pengujian otomatis |
| `npm run build` | Membuat aset untuk production |

## Deploy ke server

Panduan memasang di shared hosting ada di [docs/panduan-hosting.md](docs/panduan-hosting.md). Hal yang perlu diingat:

- `.env` produksi memakai `APP_DEBUG=false`.
- Cron tiap menit menjalankan `php artisan schedule:run` untuk tugas terjadwal.
- Foto bahan baku dan menu dibaca lewat aplikasi, jadi `storage:link` tidak diperlukan. Foto tersimpan di
  `storage/app/public/`; salin folder itu bila pindah server.
- Cadangan database lewat phpMyAdmin (**Export**) atau fitur backup hosting.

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
