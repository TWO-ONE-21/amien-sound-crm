# Toko Pancing Amien Sound — Aplikasi Web CRM (CodeIgniter 4 + MySQL)

Aplikasi **Customer Relationship Management (CRM) & E-Commerce** untuk UMKM **Toko Pancing Amien Sound**, dibangun dengan **CodeIgniter 4**, **MySQL/MariaDB**, **Tailwind CSS + Alpine.js + Bootstrap Icons** (tema **Pink `momo`/`plum`** dengan **Dark/Light Mode**), serta **Chart.js**.

> Folder aplikasi web berada di: `amien-sound-crm/`

---

## 1. Fitur Utama (3 Pilar CRM + Standar Framework CI4)

### A. CRM Operasional
- **Storefront E-Commerce dengan Sidebar Lengkap & Topbar Modern** (navigasi lengkap untuk Guest/Member: *Katalog Alat Pancing, Keranjang & Checkout, Pesanan Saya, Promo, Profil & Loyalitas, Ulasan, Dokumentasi UMKM*, filter **Kategori Pancing** `Joran, Reel, Kail, Senar, Umpan & Essen, Aksesoris`, filter **Label Rekomendasi Umpan/Alat** `Galatama, Harian, Kolam, Sungai & Waduk, Laut, Pemula, Target Ikan Mas, Target Lele & Patin`, pencarian, detail produk).
- **Keranjang Belanja AJAX Persisten** (tersimpan di `keranjang_aktif` dan otomatis dipulihkan saat member login kembali).
- **Checkout & Pembayaran Lengkap**:
  - Metode pemenuhan: **Ambil di Toko (Pickup)** & **Antar Kurir Lokal**.
  - Metode pembayaran: **Transfer Bank** (pilih rekening bank, tombol salin rekening & nominal, upload bukti bayar), **QRIS Toko** (tampil gambar QRIS + upload bukti bayar), dan **COD / Bayar di Tempat**.
- **Alur Konfirmasi Pesanan**: Verifikasi pembayaran Lunas oleh Admin -> update status (`Menunggu` -> `Diproses` -> `Siap Diambil` / `Dikirim`) -> tombol **"Pesanan Diterima"** oleh Member -> otomatis tambah poin & update segmen RFM.
- **Kasir Penjualan Langsung (POS)** dengan kontrol `+`/`-`, dukungan member & non-member, voucher, serta cetak struk/faktur (`AMS-YYYYMMDD-XXX`).
- **CRUD Produk + Upload Foto Web**, **Low-Stock Alert (`stok <= min_stok`)**, dan **Klik Nama Pelanggan -> Lightbox Bukti Bayar** langsung dari daftar transaksi.

### B. CRM Analitikal (RFM + Gamifikasi PBL)
- **Segmentasi RFM Otomatis** (`Champions`, `Loyal Customers`, `Potential Loyalist`, `At Risk`, `Lost Customers`) yang menghitung ulang Recency, Frequency, dan Monetary secara dinamis dari transaksi selesai.
- **Gamifikasi PBL (Points, Badges, Leaderboard)**:
  - **Points**: otomatis bertambah saat pesanan selesai.
  - **Badges / Tier Loyalitas**: `Bronze` -> `Silver` -> `Gold` -> `Platinum`.
  - **Leaderboard Pemancing Loyal** di panel Owner & halaman Analitik RFM.
- **Dashboard Owner Eksekutif**:
  - 10 KPI utama (Omzet Bulan Ini, Pencapaian Target Bulanan, Total Transaksi Selesai, Rata-rata Order/AOV, Pelanggan Aktif, Repeat Customer Rate, Rating Toko, Menunggu Verifikasi Bukti, Stok Menipis, Keranjang Aktif).
  - 3 Grafik **Chart.js**: Tren Omzet 6 Bulan, Distribusi Segmen RFM, dan Penjualan per Kategori Pancing.
  - Pengaturan Target Penjualan Bulanan, Konfigurasi Ambang RFM, Laporan Penjualan + Cetak PDF/Print, serta **Backup Database `.sql`** sekali klik.

### C. CRM Kolaboratif
- **Voucher / Kupon Tersegmentasi RFM** (`All`, `Champions`, `Loyal`, `Potential`, `At Risk`, `Lost`, serta `Non-Member`) dengan validasi AJAX real-time saat checkout.
- **Monitoring Keranjang Aktif (Abandoned Cart)** secara live lengkap dengan tombol follow-up WhatsApp.
- **Rating Bintang 1–5 & Ulasan Pelanggan** (tampil di halaman publik `/ulasan`) + **Balasan Admin/Owner** dengan notifikasi otomatis ke pelanggan.
- **Notifikasi Real-Time & Live Polling** (lonceng notifikasi + auto-refresh status pesanan & daftar transaksi).
- **Halaman Dokumentasi UMKM** (`/dokumentasi`) yang menampilkan profil toko, lokasi, jam operasional, dan galeri dokumentasi yang dapat diedit langsung oleh Owner.

### D. Modul E-CRM Terpadu & Omnichannel
- **Pemisahan 3 Peran Staff (`Owner`, `Admin / Kasir`, `CS & Sales`)** lengkap dengan menu **Kelola Staff & CS** (`/owner/staff`) serta **Log Aktivitas Audit** (`/owner/log-aktivitas`, `/admin/log-aktivitas`, `/cs/log-aktivitas`).
- **Riwayat Interaksi & Sales Pipeline** (`Leads`, `Prospek`, `Pelanggan Aktif`, `Repeat Buyer`, `VIP`) untuk melacak follow-up pelanggan secara terstruktur.
- **Tiket Komplain & Pusat Bantuan** (`/komplain` pada portal member) dengan nomor tiket otomatis, upload lampiran, eskalasi prioritas, serta **Merge Tiket Duplikat** di panel Owner/Admin/CS.
- **Omnichannel Inbox & Widget Live Chat**: halaman `/kontak`, widget **Live Chat** melayang yang terhubung langsung ke sesi Member maupun Guest, dan **Omnichannel Inbox** (`/owner/inbox`, `/admin/inbox`, `/cs/inbox`) lengkap dengan konversi pesan menjadi tiket komplain.
- **Otomatisasi CRM & Email Outbox** (`/owner/otomatisasi`) untuk pengingat keranjang tertinggal (*abandoned cart*), follow-up pasca pembelian, dan kampanye promo/ulang tahun tercatat di log email.

---

## 2. Akun Demo Siap Pakai

### Login Staff (Owner, Admin & CS) — `/login`
| Role | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Owner** | `owner` | `owner@amiensound.local` | `owner123` |
| **Admin / Kasir** | `admin` | `admin@amiensound.local` | `admin123` |
| **CS & Sales** | `cs` | `cs@amiensound.local` | `cs123` |
| **CS Follow-Up** | `cs_rina` | `rina.cs@amiensound.local` | `cs123` |

### Login Member — `/member/login`
Semua akun member demo menggunakan password **`member123`** (bisa login dengan `username` atau `email`):

| Nama | Username | Email | Segmen RFM Awal | Poin / Tier |
| :--- | :--- | :--- | :--- | :--- |
| Salsa Nabila | `salsa` | `salsa@member.local` | Champions | 225 pts (Gold) |
| Rizky Pratama | `rizky` | `rizky@member.local` | Loyal Customers | 110 pts (Silver) |
| Dika Mahendra | `dika` | `dika@member.local` | Potential Loyalist | 45 pts (Bronze) |
| Fajar Nugroho | `fajar` | `fajar@member.local` | At Risk | 20 pts (Bronze) |
| Bagas Saputra | `bagas` | `bagas@member.local` | Lost Customers | 8 pts (Bronze) |

### Voucher Demo Siap Uji
| Kode Voucher | Target Segmen | Min. Belanja |
| :--- | :--- | :--- |
| `STRIKE10` | Semua Pelanggan | Rp 75.000 |
| `NONMEMBER2K` | Khusus Non-Member (POS) | Rp 20.000 |
| `CHAMP15` | Khusus Champions | Rp 100.000 |
| `LOYAL12` | Khusus Loyal Customers | Rp 80.000 |
| `POTEN10K` | Khusus Potential Loyalist | Rp 60.000 |
| `WINBACK15K` | Khusus At Risk | Rp 50.000 |

---

## 3. Cara Instalasi Lokal (Laragon / XAMPP)

### Prasyarat
- PHP **>= 8.2** dengan ekstensi `intl`, `mbstring`, `mysqli`, `json`, `fileinfo` aktif.
- **Composer** (jika melakukan *clone* langsung dari GitHub tanpa folder `vendor/`).
- MySQL / MariaDB.

### Langkah-Langkah
1. Letakkan (atau *clone*) repositori ini, lalu masuk ke folder web `amien-sound-crm` (`C:\laragon\www\amien-sound-crm` atau `C:\xampp\htdocs\amien-sound-crm`):
   ```bash
   cd amien-sound-crm
   composer install
   cp .env.example .env   # di Windows CMD: copy .env.example .env
   ```
   *(Lewati `composer install` jika folder `vendor/` sudah tersedia.)*
2. Buat database MySQL baru bernama **`db_amien_sound_crm`**.
3. Pilih **salah satu** cara mengisi database:
   - **Cara 1 (Impor SQL langsung lewat phpMyAdmin/HeidiSQL):**
     Impor file `amien-sound-crm/database/amien_sound_crm.sql` ke database `db_amien_sound_crm`.
   - **Cara 2 (CLI Spark Migration + Seeder):**
     ```bash
     cd amien-sound-crm
     php spark migrate:refresh
     php spark db:seed AmienSoundSeeder
     ```
4. Sesuaikan file `amien-sound-crm/.env`:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = db_amien_sound_crm
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
   *(Jika memakai Laragon Virtual Host misalnya `http://amien-sound-crm.test/`, ubah `app.baseURL = 'http://amien-sound-crm.test/'`.)*
5. Jalankan aplikasi:
   - Via built-in server: `cd amien-sound-crm && php spark serve` -> buka `http://localhost:8080/`
   - Atau via Laragon/XAMPP Apache (root `.htaccess` sudah meneruskan otomatis ke folder `public/`).

---

## 4. Melengkapi Data Profil UMKM & Gambar Toko

Alamat outlet (`Jl. Lintas Sumatera, Bunut, Kota Kisaran Barat`), tautan Google Maps, jam buka (`Setiap Hari, 07.00 - 22.00 WIB`), nomor WhatsApp (`+62 812-6435-474`), serta contoh rekening bank sudah terpasang. Untuk melengkapi nama pemilik (masih `xyz`), mengubah rekening asli, mengganti **QRIS**, atau mengunggah **Foto Outlet / Owner / Suasana Toko**, semuanya **dapat diubah langsung tanpa menyentuh kode** melalui:

1. Login sebagai **Owner** (`/login` -> `owner` / `owner123`).
2. Buka menu **Profil & Pengaturan Toko** (`/owner/profil`).
3. Perbarui data identitas, rekening bank, unggah gambar **QRIS**, dan unggah **Foto Outlet / Owner / Suasana Toko**, lalu klik **Simpan**.
4. Produk pancing juga dapat ditambah, diedit, atau diganti fotonya langsung melalui menu **Kelola Produk** (`/owner/produk` atau `/admin/produk`).

---

## 5. Panduan Deploy ke Hosting Gratis (DOM Cloud / Alwaysdata / cPanel)

### A. Deploy Otomatis di DOM Cloud
Gunakan konfigurasi YAML berikut saat pertama kali deploy (aman untuk re-deploy/GitHub Action karena memakai `php spark app:seed-awal` yang **otomatis melewati seeding jika database sudah berisi data**, sehingga produk dan pesanan baru tidak akan tertimpa):

```yaml
source: 'https://github.com/TWO-ONE-21/amien-sound-crm'
nginx:
  root: public_html/amien-sound-crm/public
  fastcgi: 'on'
  locations:
    - match: /
      try_files: '$uri $uri/ /index.php$is_args$args'
    - match: '~ \.[^\/]+(?<!\.php)$'
      try_files: '$uri =404'
commands:
  - . amien-sound-crm/deploy-domcloud.sh
```
*(Catatan penting: pastikan pada bagian `nginx` tidak ada backslash sebelum tanda `$`, misalnya `\$uri` adalah salah, harus `$uri`.)*

Untuk update selanjutnya lewat GitHub Action / `"Tambahkan tugas deploy"` di DOM Cloud (tanpa menghapus file upload maupun data live, serta aman terhadap perbedaan permission file), cukup jalankan:
```yaml
commands:
  - git config core.filemode false
  - git fetch origin main
  - git reset --hard origin/main
  - . amien-sound-crm/deploy-domcloud.sh
```
*(Catatan upgrade: `migrate --all` akan menambahkan tabel dan kolom E-CRM baru secara aman. Jika database sudah terisi data sebelumnya, `app:seed-awal` sengaja melewati seeding agar data live tidak tertimpa — akun CS tambahan dapat dibuat langsung dari menu **Owner -> Kelola Staff & CS** (`/owner/staff`).)*

### B. Hosting Manual / cPanel / Alwaysdata
1. Upload seluruh isi folder `amien-sound-crm/` ke server hosting (atau clone lalu jalankan `composer install --no-dev` dan salin `.env.example` ke `.env`).
2. Atur **Document Root / Web Root** mengarah ke folder `public/` (jika hosting tidak mengizinkan ubah Document Root, file `.htaccess` di root proyek sudah otomatis me-rewrite request ke `public/`).
3. Buat database MySQL di panel hosting dan impor `amien-sound-crm/database/amien_sound_crm.sql` (atau jalankan `php spark migrate --all && php spark app:seed-awal`).
4. Ubah `amien-sound-crm/.env`:
   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://domain-anda.com/'

   database.default.hostname = <host_db_hosting>
   database.default.database = <nama_db_hosting>
   database.default.username = <user_db_hosting>
   database.default.password = <pass_db_hosting>
   ```
5. Pastikan izin folder writable & upload (`chmod -R 775 writable public/uploads`).

---

## 6. Panduan Alur Presentasi (Mata Kuliah CRM & Pemrograman Framework)

1. **Storefront & Kebutuhan Spesifik Toko Pancing**: Tunjukkan katalog alat pancing bertema Pink + Dark/Light Mode, filter **Kategori Pancing** dan **Label Rekomendasi Umpan/Alat** (`Galatama`, `Kolam`, `Target Ikan Mas`), serta halaman **Dokumentasi UMKM** (`/dokumentasi`).
2. **CRM Operasional & Framework CI4**:
   - Tambahkan produk ke keranjang (AJAX tanpa reload), tunjukkan **Abandoned Cart** muncul real-time di panel Admin.
   - Uji **segment guard** voucher (`CHAMP15` ditolak untuk member baru, `STRIKE10` diterima) lalu checkout via **Transfer Bank** / **QRIS** + upload bukti bayar.
   - Di panel Admin, klik nama pelanggan di tabel transaksi untuk langsung melihat **Lightbox Bukti Bayar**, verifikasi **Lunas**, ubah status -> tunjukkan **notifikasi real-time** masuk di akun Member.
   - Member klik **"Pesanan Diterima"** -> poin bertambah -> beri **Rating Bintang 5 & Ulasan** -> Admin membalas ulasan.
   - Tunjukkan **Kasir POS (`+`/`-`)** & **Cetak Struk** (`AMS-...`).
3. **CRM Analitikal (RFM + Gamifikasi PBL) & Panel Owner**:
   - Login sebagai **Owner** -> tunjukkan **10 KPI**, **3 Grafik Chart.js** (Omzet, Distribusi RFM, Penjualan per Kategori Pancing), **Low-Stock Alert**, **Leaderboard Pemancing**, halaman **Analitik RFM** (termasuk kenaikan segmen otomatis pasca transaksi), **Laporan Penjualan + Cetak**, **Edit Profil Toko**, dan **Backup Database `.sql`**.
4. **E-CRM Omnichannel, Tiket Komplain, Pipeline & Otomatisasi**:
   - Kirim pesan melalui widget **Live Chat** atau `/kontak` sebagai Member maupun Guest, lalu buka **Omnichannel Inbox** (`/cs/inbox` atau `/owner/inbox`) untuk membalas atau mengonversi pesan ke tiket.
   - Ajukan komplain di portal Member (`/komplain`), tangani di panel **CS & Sales** (`/login` -> `cs` / `cs123`), perbarui status **Sales Pipeline** (`/cs/pipeline`), serta tunjukkan **Otomatisasi CRM** (`/owner/otomatisasi`), **Kelola Staff** (`/owner/staff`), dan **Log Aktivitas** (`/owner/log-aktivitas`).
