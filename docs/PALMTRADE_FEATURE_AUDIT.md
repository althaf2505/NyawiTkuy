# Laporan Audit & Implementasi Fitur PalmTrade

Laporan komprehensif audit fitur, pemetaan entitas database PostgreSQL 14.5, file yang dibuat dan diubah pada aplikasi PalmTrade.

---

## 1. Status Audit 14 Fitur PalmTrade

| No | Modul / Fitur | Status Awal | Status Terakhir | Tindakan yang Dikerjakan |
| :---: | --- | :---: | :---: | --- |
| 1 | **Business Profile** | Parsial (Buyer saja) | **Lengkap & Terintegrasi** | Mempertahankan profil buyer, menambahkan modul Profil & Pengaturan Akun Admin (`/admin/profile`) serta Profil Sales Representative (`/sales/profile`). |
| 2 | **Category Management** | Implisit pada kolom produk | **Lengkap & Terintegrasi** | Menyediakan modul Manajemen Kategori (`/admin/categories`), menampilkan rekapitulasi jumlah produk total & aktif per kategori, serta fitur pembaruan kategori. |
| 3 | **Product Documents** | Belum ada | **Lengkap & Terintegrasi** | Menambahkan migrasi tabel `product_documents`, relasi Eloquent, fitur upload dokumen mutu (COA, RSPO, MSDS) di admin, dan unduhan berkas publik pada detail produk. |
| 4 | **RFQ Management** | Ada | **Lengkap & Terintegrasi** | Memvalidasi kepemilikan data, pencegahan bypass klausa OR pencarian, dan validasi keaktifan produk. |
| 5 | **Quotation** | Ada | **Lengkap & Terintegrasi** | Alur penerbitan penawaran resmi dengan Incoterms, syarat bayar, validitas tanggal, dan kalkulasi backend. |
| 6 | **Negotiation History** | Ada | **Lengkap & Terintegrasi** | Riwayat versi penawaran berurutan, penanganan counter-offer dua arah, dan pencegahan modifikasi tawaran kadaluarsa. |
| 7 | **Order Documents** | Belum ada | **Lengkap & Terintegrasi** | Menambahkan migrasi tabel `order_documents`, fitur upload dokumen ekspor (B/L, Commercial Invoice, Packing List, COO) di admin, dan akses download berizin untuk buyer pemilik pesanan. |
| 8 | **Payment Upload** | Ada | **Lengkap & Terintegrasi** | Mengamankan penyimpanan bukti pembayaran pada disk `private` (bukan public symlink), validasi MIME & ukuran. |
| 9 | **Payment Verification** | Ada | **Lengkap & Terintegrasi** | Penguncian baris (`lockForUpdate`), verifikasi/penolakan dengan catatan, pemindahan otomatis status order ke `processing`, serta pemblokiran mutlak bagi Sales Representative. |
| 10 | **Export Tracking** | Ada | **Lengkap & Terintegrasi** | Penerbitan jadwal kargo kapal, pencatatan log event linimasa lokasi pengapalan, dan transisi otomatis order menjadi `completed` saat status `delivered`. |
| 11 | **Sales Representative Dashboard** | Belum terhubung penuh | **Lengkap & Terintegrasi** | Menyediakan dashboard khusus koordinasi penjualan dengan metrik operasional, ringkasan aktivitas transaksi terkini, serta batasan wewenang yang tegas. |
| 12 | **Follow-up Activity** | Hanya metrik mentah | **Lengkap & Terintegrasi** | Menyediakan area monitoring terfokus (`/sales/monitoring/follow-ups`) yang memecah kebutuhan aksi: RFQ yang butuh tanggapan, order menunggu pembayaran, dan kapal dalam pelayaran. |
| 13 | **Buyer Management** | Ada | **Lengkap & Terintegrasi** | Tinjauan profil perusahaan buyer dan rekam jejak transaksi historis di dashboard admin. |
| 14 | **CSV Reporting** | Ada | **Lengkap & Terintegrasi** | Laporan analitik keuangan, rekap status pesanan, dan ekspor streaming CSV pesanan yang kompatibel dengan Excel. |

---

## 2. Pemetaan Struktur Database Aktual ke Target ERD PalmTrade

| Target Entitas PalmTrade | Tabel Database Aktual | Kolom & Karakteristik Utama |
| --- | --- | --- |
| **1. USERS** | `users` | `id`, `name`, `email`, `password`, `role` (admin/buyer/sales_representative), `is_active`, `remember_token`, `timestamps` |
| **2. BUSINESSES** | `users` (terintegrasi) | `company_name`, `country`, `phone`, `business_address` |
| **3. CATEGORIES** | `products.category` + `AdminCategoryController` | Pengelompokan string terindeks dengan agregasi dinamis produk per kategori |
| **4. PRODUCTS** | `products` | `id`, `name`, `slug`, `sku`, `category`, `description`, `specifications` (json), `indicative_price`, `currency`, `unit`, `moq`, `stock_capacity`, `origin`, `is_active`, `softDeletes` |
| **5. DOCUMENTS** | `product_documents` (baru) | `id`, `product_id`, `title`, `document_type`, `file_path`, `file_size`, `is_public`, `timestamps` |
| **6. INQUIRIES** | `quotations`, `quotation_items` | `quotation_number`, `user_id`, `destination_country`, `destination_port`, `notes`, `status` |
| **7. NEGOTIATIONS** | `quotation_offers`, `quotation_offer_items` | `quotation_id`, `version`, `offered_by`, `currency`, `total_amount`, `trade_terms`, `payment_terms`, `valid_until`, `status` |
| **8. ORDERS** | `orders`, `order_items` | `order_number`, `user_id`, `quotation_id`, `quotation_offer_id`, `total_amount`, `currency`, `trade_terms`, `payment_terms`, `status` |
| **9. ORDER_DOCUMENTS** | `order_documents` (baru) | `id`, `order_id`, `title`, `document_type`, `file_path`, `file_size`, `timestamps` |
| **10. EXPORT_TRACKINGS** | `shipments`, `shipment_updates` | `shipment_number`, `order_id`, `origin`, `destination`, `carrier`, `tracking_reference`, `estimated_arrival`, `status`, event updates |
| **11. PAYMENTS** | `payments` | `payment_number`, `order_id`, `amount`, `currency`, `method`, `reference`, `proof_file`, `status`, `verified_by`, `verified_at`, `rejection_reason` |

---

## 3. Daftar File yang Dibuat & Diubah

### A. Migrasi Database Baru:
1. `database/migrations/2026_11_25_000011_add_sales_representative_role_and_order_guards.php`:
   - Melepas CHECK constraint enum lama pada PostgreSQL 14.5 secara aman.
   - Mengubah kolom `role` menjadi `string(30)`.
   - Menambahkan kolom `is_active` boolean berindeks.
   - Menambahkan unique constraint pada `orders.quotation_id` dan `orders.quotation_offer_id`.
2. `database/migrations/2026_11_25_000012_create_trade_document_tables.php`:
   - Membuat tabel `product_documents` untuk sertifikasi/COA produk.
   - Membuat tabel `order_documents` untuk dokumen ekspor dan pelayaran kargo.

### B. Model Eloquent yang Dibuat & Diubah:
1. `app/Models/ProductDocument.php` (Baru)
2. `app/Models/OrderDocument.php` (Baru)
3. `app/Models/Product.php` (Diperbarui relasi `documents()`)
4. `app/Models/Order.php` (Diperbarui relasi `documents()`)
5. `app/Models/User.php` (Diperbarui casts, fillable, helper `isSalesRepresentative()`)

### C. Controller yang Dibuat & Diubah:
1. `app/Http/Controllers/Admin/AdminCategoryController.php` (Baru)
2. `app/Http/Controllers/Admin/AdminDocumentController.php` (Baru)
3. `app/Http/Controllers/Admin/AdminProfileController.php` (Baru)
4. `app/Http/Controllers/Admin/AdminSalesRepresentativeController.php` (Baru)
5. `app/Http/Controllers/Sales/SalesWorkspaceController.php` (Diperbarui)
6. `app/Http/Controllers/Sales/SalesProfileController.php` (Baru)
7. `app/Http/Controllers/WorkspaceController.php` (Diperbarui metrik aktual database)
8. `app/Http/Controllers/PublicController.php` (Diperbarui unduhan dokumen produk & muat data)
9. `app/Http/Controllers/Buyer/BuyerOrderController.php` (Diperbarui unduhan dokumen pesanan)
10. `app/Http/Controllers/Admin/AdminOrderController.php` (Diperbarui relasi dokumen)
11. `app/Http/Controllers/Admin/AdminProductController.php` (Diperbarui relasi dokumen)
12. `app/Http/Controllers/AuthController.php` (Diperbarui redirect berbasis 3 role & proteksi registrasi)

### D. Views (Blade) yang Dibuat & Diubah:
1. `resources/views/layouts/dashboard.blade.php` (Navigasi dinamis Admin, Buyer, Sales Representative)
2. `resources/views/workspace/dashboard.blade.php` (Tampilan metrik riil & ringkasan perdagangan)
3. `resources/views/sales/dashboard.blade.php` (Dashboard operasional Sales Representative)
4. `resources/views/sales/monitoring.blade.php` (Monitoring spesifik 5 area transaksi)
5. `resources/views/sales/profile.blade.php` (Pengaturan akun sales)
6. `resources/views/admin/categories/index.blade.php` (Manajemen kategori)
7. `resources/views/admin/profile.blade.php` (Pengaturan akun eksportir)
8. `resources/views/admin/sales-representatives/index.blade.php` (Pengelolaan staf sales)
9. `resources/views/admin/orders/show.blade.php` (Upload & kelola dokumen ekspor)
10. `resources/views/buyer/orders/show.blade.php` (Unduh dokumen ekspor resmi)
11. `resources/views/admin/products/edit.blade.php` (Kelola dokumen sertifikasi produk)
12. `resources/views/public/product.blade.php` (Informasi eksportir resmi & dokumen pendukung)

### E. Routing & Konfigurasi:
1. `routes/web.php` (73 routes terdaftar dengan proteksi middleware berbasis role)
2. `config/filesystems.php` (Konfigurasi disk `private` untuk berkas keuangan & ekspor)
3. `database/factories/UserFactory.php` (Pengaturan default aman `role: buyer` dan `is_active: true`)
4. `database/seeders/DatabaseSeeder.php` (Akun demo 3 role terdaftar)
