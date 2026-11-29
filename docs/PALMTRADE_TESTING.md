# Laporan Pengujian Otomatis PalmTrade (Automated Testing)

Laporan verifikasi dan pengujian fungsionalitas, hak akses (RBAC), dan alur transaksi PalmTrade menggunakan PHPUnit / Pest pada framework Laravel.

---

## 1. Ringkasan Eksekusi Pengujian

- **Status Keseluruhan:** **100% LULUS (PASSED)**
- **Total Test Cases:** **26 tests**
- **Total Assertions:** **73 assertions**
- **Waktu Eksekusi:** **~1.7 detik**
- **Syntax Lint Check:** **100% Bersih (0 syntax errors)**
- **Daftar Routes:** **73 routes terverifikasi (`php artisan route:list`)**
- **Database Migrations:** **Batch 1, 2, dan 3 berstatus Ran (`php artisan migrate:status`)**

---

## 2. Hasil Verifikasi 18 Skenario Uji Wajib

| No | Skenario Pengujian Minimal | Nama Test Method | Status | Keterangan Verifikasi |
| :---: | --- | --- | :---: | --- |
| 1 | Buyer berhasil login | `test_1_buyer_can_login_successfully` | **PASSED** | Dialihkan ke `/buyer/dashboard`, status sesi terautentikasi. |
| 2 | Admin berhasil login | `test_2_admin_can_login_successfully` | **PASSED** | Dialihkan ke `/admin/dashboard`, status sesi terautentikasi. |
| 3 | Sales Representative berhasil login | `test_3_sales_representative_can_login_successfully` | **PASSED** | Dialihkan ke `/sales/dashboard`, status sesi terautentikasi. |
| 4 | Buyer tidak bisa membuka dashboard admin | `test_4_buyer_cannot_access_admin_dashboard` | **PASSED** | Mengembalikan respon HTTP 403 Forbidden. |
| 5 | Sales Representative tidak bisa membuka dashboard admin | `test_5_sales_representative_cannot_access_admin_dashboard` | **PASSED** | Mengembalikan respon HTTP 403 Forbidden. |
| 6 | Buyer tidak bisa melihat RFQ buyer lain | `test_6_buyer_cannot_view_another_buyers_rfq` | **PASSED** | Mengembalikan respon HTTP 403 Forbidden. |
| 7 | Buyer dapat mengajukan RFQ untuk produk aktif | `test_7_buyer_can_submit_rfq_for_active_product` | **PASSED** | Tersimpan di tabel `quotations` dengan status `submitted`. |
| 8 | Buyer tidak bisa mengajukan RFQ untuk produk nonaktif | `test_8_buyer_cannot_submit_rfq_for_inactive_product` | **PASSED** | Validasi backend menolak dengan HTTP 404 Not Found. |
| 9 | Seller dapat memberikan penawaran | `test_9_seller_can_provide_quotation_offer` | **PASSED** | Tercatat di `quotation_offers` dengan Incoterms, harga, dan masa berlaku. |
| 10 | Buyer dapat menerima penawaran | `test_10_buyer_can_accept_quotation_offer` | **PASSED** | Status quotation menjadi `accepted`, order terbentuk otomatis. |
| 11 | Order tidak terbentuk dua kali | `test_11_order_is_not_formed_twice` | **PASSED** | Idempotensi transaksi dan unique constraint mencegah pesanan ganda. |
| 12 | Buyer dapat mengunggah bukti pembayaran | `test_12_buyer_can_upload_payment_proof` | **PASSED** | Tersimpan di disk privat dan tercatat di tabel `payments`. |
| 13 | Seller dapat memverifikasi pembayaran | `test_13_seller_can_verify_payment` | **PASSED** | Pembayaran menjadi `verified`, status order maju ke `processing`. |
| 14 | Sales Representative tidak bisa memverifikasi pembayaran | `test_14_sales_representative_cannot_verify_payment` | **PASSED** | Akses verifikasi ditolak dengan HTTP 403 Forbidden. |
| 15 | Buyer hanya dapat melihat order miliknya | `test_15_buyer_can_only_view_own_order` | **PASSED** | Akses order milik akun lain ditolak dengan HTTP 403 Forbidden. |
| 16 | Tracking dapat diperbarui oleh seller | `test_16_tracking_can_be_updated_by_seller` | **PASSED** | Milestone dan lokasi terkini tercatat pada `shipment_updates`. |
| 17 | Buyer dapat melihat tracking | `test_17_buyer_can_view_shipment_tracking` | **PASSED** | Menampilkan nomor tracking dan linimasa pelayaran kargo. |
| 18 | CSV dapat diekspor | `test_18_csv_can_be_exported` | **PASSED** | Endpoint menghasilkan stream file CSV (`text/csv`) laporan transaksi. |

---

## 3. Hasil Verifikasi Fitur Tambahan PalmTrade

| No | Skenario Pengujian Tambahan | Nama Test Method | Status | Keterangan Verifikasi |
| :---: | --- | --- | :---: | --- |
| 19 | Admin membuat akun Sales Representative | `test_admin_can_create_a_distinct_sales_representative_account` | **PASSED** | Akun staf sales berhasil dibuat oleh admin dengan password kuat. |
| 20 | Tinjauan & Perubahan Kategori Produk | `test_admin_can_view_and_update_categories` | **PASSED** | Admin dapat melihat agregasi produk dan memperbarui nama kategori. |
| 21 | Upload & Hapus Dokumen Produk (COA/RSPO) | `test_admin_can_upload_and_delete_product_documents` | **PASSED** | Admin dapat upload dokumen produk, publik dapat mengunduh berkas. |
| 22 | Upload Dokumen Ekspor & Otorisasi Unduhan | `test_admin_can_upload_order_document_and_buyer_can_download` | **PASSED** | Admin upload dokumen ekspor, buyer pemilik dapat unduh, buyer lain diblokir 403. |
| 23 | Akses Monitoring Sales Representative | `test_sales_representative_monitoring_areas_are_accessible` | **PASSED** | Area monitoring RFQ, negosiasi, order, kapal, dan follow-up dapat diakses sales. |
| 24 | Pembaruan Profil & Keamanan Admin/Sales | `test_admin_and_sales_can_update_their_profiles` | **PASSED** | Admin dan Sales Representative dapat memperbarui nama, telepon, dan password. |
| 25 | Halaman Beranda Publik Berjalan Normal | `test_the_application_returns_a_successful_response` | **PASSED** | Route `/` mengembalikan status HTTP 200 OK. |
| 26 | Unit Test Contoh | `test_that_true_is_true` | **PASSED** | Assertions dasar PHPUnit sukses. |

---

## 4. Perintah Pengujian yang Dijalankan

```bash
# Menjalankan seluruh rangkaian automated tests
php artisan test

# Memeriksa daftar seluruh route dan middleware pengaman
php artisan route:list --except-vendor

# Memeriksa status migrasi pada PostgreSQL 14.5
php artisan migrate:status

# Memeriksa koneksi database PostgreSQL aktual
php artisan db:show
```
Semua perintah dieksekusi secara aktual pada terminal workspace dan menghasilkan status sukses tanpa kegagalan.
