# PalmTrade (NyawiTKuy)

**PalmTrade** adalah platform web **B2B Marketplace Ekspor Kelapa Sawit Indonesia** berbasis **Laravel 13** dan **PostgreSQL** yang menghubungkan eksportir kelapa sawit terverifikasi di Indonesia dengan pembeli (*buyer*) internasional melalui alur transaksi perdagangan ekspor terintegrasi.

---

## Fitur Utama

### 1. Portal Publik
- Katalog produk komoditas kelapa sawit (*Crude Palm Oil*, *Refined Palm Oil*, *Palm Kernel*, *Crude Palm Kernel Oil*) dengan pencarian, filter kategori, dan filter visibilitas eksportir terverifikasi (`Product::scopeCatalogVisible`).
- Profil eksportir resmi beserta dokumen sertifikat mutu publik (seperti COA / RSPO).
- Halaman informasi proses ekspor, profil platform, dan form kontak publik.
- Pengalih bahasa **Indonesia (`id`) / Inggris (`en`)** secara *real-time*.

### 2. Workspace Buyer
- Pengajuan **Inquiry / RFQ (Request for Quotation)** dengan validasi otomatis kuantitas terhadap *Minimum Order Quantity* (MOQ).
- **Negosiasi Berversi (*Offer / Counter-Offer*)** dengan eksportir lengkap beserta harga satuan, kuantitas, mata uang, *Incoterms* (FOB/CIF), *payment terms*, dan masa berlaku penawaran (`valid_until`).
- Pembentukan **Order & Invoice** otomatis (`ORD-...` & `INV-...`) saat penawaran disetujui.
- Pengunggahan bukti transfer (*manual bank transfer*) ke rekening resmi platform yang dikelola Admin.
- Pemantauan **Export Tracking** dan pengunduhan dokumen ekspor resmi.

### 3. Workspace Exporter
- Manajemen katalog produk komoditas ekspor dan dokumen legalitas/mutu perusahaan.
- Pengelolaan Inquiry masuk, pengiriman penawaran resmi (*Quotation*), serta negosiasi dengan Buyer.
- Pengunggahan dokumen ekspor per order (*Bill of Lading*, *Packing List*, *Certificate of Origin*, dll.) dan pembaruan status pengiriman kapal (*Export Tracking*) setelah pembayaran diverifikasi Admin.

### 4. Admin Platform Governance
- Verifikasi & persetujuan pendaftaran perusahaan eksportir serta dokumen legalitas/sertifikat.
- Moderasi produk eksportir sebelum tampil di katalog publik.
- Verifikasi atau penolakan bukti pembayaran Buyer (`PaymentVerificationService`).
- Pengelolaan rekening bank tujuan transaksi, manajemen user, laporan transaksi (termasuk ekspor CSV), pesan kontak, dan audit log (`ActivityLogger`).

---

## Tech Stack & Arsitektur

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend Framework** | PHP `^8.3`, Laravel `^13.17` |
| **Database** | PostgreSQL (`pgsql`, PDO) |
| **Frontend & Styling** | Laravel Blade, Tailwind CSS v4 (`@tailwindcss/vite`), CSS Design Tokens |
| **Asset Bundler & Font** | Vite v8 (`laravel-vite-plugin`), Bunny Fonts (`Plus Jakarta Sans` & `JetBrains Mono`) |
| **Arsitektur Kode** | MVC + Service Layer + Policy + Middleware + Form Request |
| **Multi-Bahasa (i18n)** | `lang/id.json`, `lang/en.json`, `SetLocale` Middleware, `LocaleController`, & `helpers.php` |
| **Testing** | PHPUnit `^12.5` (Feature Workflow & Governance Tests) |

### Keamanan & Integritas Data
- **Role-Based Access Control (RBAC):** Pemisahan rute dan akses untuk `admin`, `exporter`, dan `buyer` melalui middleware `EnsureUserHasRole`, serta kewajiban verifikasi email (`verified`) untuk transaksi Buyer.
- **Record-Level Authorization:** Pencegahan IDOR menggunakan Laravel Policies (`OrderPolicy`, `InquiryPolicy`, `ProductPolicy`, `DocumentPolicy`).
- **Concurrency & Race Condition Protection:** Pembentukan order (`OrderCreationService`) dan verifikasi pembayaran (`PaymentVerificationService`) dibungkus `DB::transaction()` + *pessimistic locking* (`lockForUpdate()`) serta *unique constraint* pada tabel `orders`.
- **Database Integrity:** Memanfaatkan PostgreSQL `CHECK` constraints di level migrasi untuk status dan nilai numerik positif.
- **Private File Storage:** Bukti pembayaran, dokumen legalitas, dan dokumen order disimpan di disk `private` (`storage/app/private`) tanpa *public symlink*, dan hanya dapat diunduh melalui controller yang lolos otorisasi `Gate::authorize()`.

---

## Struktur Direktori Utama

```text
├── api/index.php                  # Entry point runtime serverless (Vercel)
├── app/
│   ├── Http/
│   │   ├── Controllers/           # Auth, Public, Locale, Workspace, Admin/, Buyer/, Exporter/
│   │   ├── Middleware/            # EnsureUserHasRole, SetLocale
│   │   └── Requests/              # Form Request validation (Auth)
│   ├── Models/                    # Eloquent Models (User, Business, Product, Inquiry, Negotiation, Order, Payment, dll.)
│   ├── Policies/                  # DocumentPolicy, InquiryPolicy, OrderPolicy, ProductPolicy
│   ├── Providers/                 # AppServiceProvider (View Composer sidebar badges)
│   ├── Services/                  # OrderCreationService, PaymentVerificationService, ActivityLogger
│   └── Support/helpers.php        # Helper format angka, mata uang, & tanggal sesuai locale (ID/EN)
├── config/                        # Konfigurasi database, filesystems (disk private/public), auth, dll.
├── database/
│   ├── migrations/                # 16 skema migrasi tabel PostgreSQL + CHECK constraints
│   └── seeders/DatabaseSeeder.php # Data awal kategori, rekening bank, akun demo, & produk
├── docs/                          # Dokumentasi alur transaksi, audit fitur, & panduan tanya jawab
├── lang/                          # Kamus terjemahan id.json, en.json, & validation.php
├── resources/
│   ├── css/                       # tokens.css, app.css (Tailwind v4), components.css
│   ├── js/                        # app.js
│   └── views/                     # Blade layouts, components, public, auth, buyer, exporter, admin
├── routes/web.php                 # Definisi seluruh rute aplikasi
├── tests/Feature/                 # Pengujian otomatis alur transaksi & tata kelola
└── vite.config.js                 # Konfigurasi Vite, Tailwind v4, & Bunny Fonts
```

---

## Alur Singkat Transaksi B2B

```text
[Katalog Publik]
       │
       ▼
[Buyer Kirim Inquiry / RFQ] ──► Validasi MOQ & produk aktif
       │
       ▼
[Negosiasi Berversi]        ──► Exporter kirim Quotation ↔ Buyer Accept / Reject / Counter-Offer
       │
       ▼
[Order & Invoice Terbentuk] ──► DB::transaction + lockForUpdate() (ORD-... & INV-...)
       │
       ▼
[Upload Bukti Transfer]     ──► Disimpan di disk private, status Order: payment_review
       │
       ▼
[Verifikasi oleh Admin]     ──► Verify (Order -> processing) atau Reject (kembali pending_payment)
       │
       ▼
[Dokumen Ekspor & Tracking] ──► Exporter unggah B/L, COO, Packing List & update pelayaran
       │
       ▼
[Order Completed]
```

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **PHP** `>= 8.3` (dengan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**
- **PostgreSQL**
- **Node.js & npm**

### Langkah Setup

1. **Clone repository**
   ```bash
   git clone <url-repository-anda>
   cd NyawiTKuy
   ```

2. **Install dependency PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan sesuaikan file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Ubah konfigurasi database di `.env` agar terhubung ke PostgreSQL lokal Anda:
   ```env
   APP_NAME=PalmTrade
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id

   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=palmtrade
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```
   *(Pastikan database `palmtrade` sudah dibuat di PostgreSQL. Alternatifnya, Anda juga dapat mengimpor file [`palmtrade.sql`](palmtrade.sql) jika diperlukan.)*

4. **Jalankan migrasi, seeder, dan storage link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend (Tailwind CSS v4 + Vite)**
   - Untuk mode development (*hot reload*):
     ```bash
     npm run dev
     ```
   - Atau build untuk production:
     ```bash
     npm run build
     ```

6. **Jalankan server Laravel**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://localhost:8000` (atau melalui virtual host Laragon jika menggunakan Laragon).

---

## Akun Demo (Hasil Seeder)

Setelah menjalankan `php artisan db:seed`, akun bawaan berikut tersedia untuk pengujian (password default seluruh akun: `password`):

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@palmtrade.id` | `password` | Mengelola verifikasi eksportir, pembayaran, & laporan |
| **Buyer** | `buyer@palmtrade.id` | `password` | Mengajukan inquiry, negosiasi, & upload bukti bayar |
| **Exporter** | `lampung@palmtrade.id` | `password` | PT Palm Lampung (status sudah `approved`) |

---

## Menjalankan Automated Test

Pengujian fitur menggunakan PHPUnit dengan konfigurasi database test `palmtrade_test` pada [`phpunit.xml`](phpunit.xml). Pastikan database `palmtrade_test` tersedia di PostgreSQL, lalu jalankan:

```bash
php artisan test
```

---

## Deployment (Vercel)

Repository ini juga menyertakan konfigurasi [`vercel.json`](vercel.json) dan [`api/index.php`](api/index.php) untuk deployment berbasis `vercel-php@0.8.0`:
- Direktori penyimpanan sementara diarahkan ke `/tmp/storage` karena filesystem serverless bersifat *read-only*.
- Konfigurasi `SESSION_DRIVER=cookie` dan `CACHE_STORE=array` digunakan agar sesi tetap berjalan pada lingkungan *stateless*.
- Aset hasil build (`public/build/*` dan `public/images/*`) dilayani langsung sebagai file statis.
