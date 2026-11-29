# Alur Transaksi Terintegrasi PalmTrade (RFQ hingga Pengiriman)

Aplikasi PalmTrade mengimplementasikan alur transaksi perdagangan komoditas ekspor kelapa sawit internasional secara terintegrasi melalui 9 tahap:

```
[Tahap 1: Buyer Mencari Produk]
              ↓
[Tahap 2: Buyer Mengajukan RFQ]
              ↓
[Tahap 3: Seller Meninjau RFQ & Memberi Penawaran Resmi]
              ↓
[Tahap 4: Proses Negosiasi (Accept / Reject / Counter-Offer)]
              ↓
[Tahap 5: Pembentukan Kontrak Pesanan (Order)]
              ↓
[Tahap 6: Pembayaran di Luar Sistem & Upload Bukti Remittance]
              ↓
[Tahap 7: Verifikasi Pembayaran oleh Admin/Seller]
              ↓
[Tahap 8: Export Tracking (Pelayaran, Logistik, Dokumen Ekspor)]
              ↓
[Tahap 9: Penyelesaian Pesanan (Completed)]
```

---

## Rincian Tahapan Alur Transaksi

### TAHAP 1 — BUYER MENCARI PRODUK
- **Aksi:** Buyer menelusuri katalog komoditas publik (`/products`).
- **Fitur:** Pencarian berdasarkan nama komoditas/SKU, filter kategori (Crude Palm Oil, Refined Palm Oil, Palm Kernel, Specialty Fats), filter ketersediaan pasokan, sorting harga/waktu, dan pagination.
- **Detail:** Halaman detail produk menampilkan deskripsi, spesifikasi teknis FFA/kelembaban, informasi MOQ, kapasitas pasokan, informasi eksportir resmi, dan dokumen pendukung mutu (COA/RSPO).

### TAHAP 2 — BUYER MENGAJUKAN RFQ (REQUEST FOR QUOTATION)
- **Aksi:** Buyer memilih produk aktif dan mengisi formulir pengajuan RFQ (`/buyer/quotations/create`).
- **Validasi Backend:**
  - Memastikan komoditas berstatus aktif (`is_active = true`). Produk nonaktif ditolak dengan HTTP 404.
  - Memastikan kuantitas memenuhi Minimum Order Quantity (`quantity >= product.moq`).
  - Menyimpan negara tujuan (`destination_country`), pelabuhan bongkar (`destination_port`), dan catatan kebutuhan teknis.
- **Hasil:** Data tersimpan pada entitas `quotations` dengan status `submitted`.

### TAHAP 3 — SELLER MEMPROSES RFQ
- **Aksi:** Admin/Seller melihat daftar RFQ masuk pada modul `/admin/quotations`.
- **Eksekusi:** Admin membuka detail RFQ dan menyusun penawaran resmi (Quotation Offer):
  - Harga satuan (Unit Price).
  - Kuantitas disepakati.
  - Mata uang perdagangan (USD/EUR/IDR).
  - Ketentuan perdagangan Incoterms (cth: FOB Belawan, CIF Rotterdam).
  - Ketentuan pembayaran (cth: Irrevocable LC at sight, T/T 100% advance).
  - Batas masa berlaku penawaran (`valid_until`).
- **Hasil:** Status RFQ diperbarui menjadi `quoted`, penawaran tercatat sebagai Versi 1 di `quotation_offers` dengan status `sent`.

### TAHAP 4 — PROSES NEGOSIASI (COUNTER-OFFER)
- **Aksi:** Buyer meninjau lembar penawaran pada `/buyer/quotations/{id}`.
- **Opsi Buyer:**
  1. **Menerima (Accept):** Melanjutkan langsung ke pembentukan pesanan (Tahap 5).
  2. **Menolak (Reject):** Penawaran ditandai `rejected` dan proses dihentikan.
  3. **Negosiasi Ulang (Counter-Offer):** Buyer mengajukan target harga baru, kuantitas alternatif, dan catatan komersial.
- **Riwayat Negosiasi:**
  - Setiap penawaran balik dicatat dengan kenaikan nomor versi (`version + 1`) dan penanda pihak pengaju (`offered_by: buyer` / `offered_by: admin`).
  - Seller dapat meninjau counter-offer buyer dan memilih untuk menyetujuinya atau menolaknya.

### TAHAP 5 — PEMBENTUKAN PESANAN (ORDER)
- **Pemicu:** Penawaran disetujui (baik persetujuan penawaran seller oleh buyer, atau persetujuan counter-offer buyer oleh seller).
- **Proteksi Integritas & Idempotensi Backend:**
  - Transaksi dibungkus dalam `DB::transaction()` dengan pesimistic locking (`lockForUpdate()`).
  - Database constraint unik diterapkan pada `orders.quotation_id` dan `orders.quotation_offer_id`.
  - Sistem menjamin Order hanya terbentuk tepat 1 (satu) kali dan mencegah pembentukan order ganda akibat request berulang atau race conditions.
  - Total nilai transaksi dihitung ulang secara mutlak di backend (`unit_price * quantity`), tidak mempercayai input frontend.
- **Hasil:** Entitas `orders` terbentuk dengan status awal `awaiting_payment` beserta snapshot `order_items`.

### TAHAP 6 — PEMBAYARAN & UPLOAD BUKTI TRANSFER
- **Mekanisme:** Buyer menyelesaikan pembayaran komoditas internasional di luar sistem sesuai ketentuan kontrak (T/T Telegraphic Transfer Swift MT103 atau Letter of Credit at sight).
- **Aksi:** Buyer mengunggah bukti pembayaran di halaman pesanan (`/buyer/orders/{id}`).
- **Data Tersimpan:** Jumlah pembayaran, mata uang, metode pembayaran, nomor referensi bank, berkas bukti transfer, dan waktu pengiriman.
- **Keamanan Berkas:** File bukti pembayaran disimpan pada disk privat (`storage/app/private/payments`), bukan di direktori publik symlink.

### TAHAP 7 — VERIFIKASI PEMBAYARAN
- **Aksi:** Admin/Seller memeriksa bukti pembayaran pada `/admin/payments/{id}`.
- **Keputusan:**
  - **Verify:** Pembayaran berstatus `verified`, timestamp verifikasi dan ID admin dicatat. Status order otomatis bergeser dari `awaiting_payment` ke `processing` (persiapan kargo tangki/pemuatan).
  - **Reject:** Pembayaran berstatus `rejected` dengan alasan penolakan wajib diisi untuk perbaikan buyer.
- **Proteksi Role:** Sales Representative dilarang keras melakukan aksi verifikasi pembayaran (ditegakkan di level controller & middleware).

### TAHAP 8 — EXPORT TRACKING & LOGISTIK
- **Aksi:** Admin/Seller menerbitkan jadwal pengiriman kapal (`/admin/shipments/create`) dan mengunggah dokumen ekspor resmi (`order_documents`).
- **Pembaruan Milestone:** Seller memperbarui posisi kargo:
  - `preparing`: Persiapan kargo di tangki pelabuhan muat.
  - `ready_to_ship`: Kargo lolos inspeksi surveyor dan siap muat kapal.
  - `in_transit`: Kapal berangkat dari pelabuhan muat (On Board Ocean Vessel).
  - `arrived`: Kapal tiba di pelabuhan tujuan.
  - `delivered`: Kargo selesai dibongkar dan diterima oleh buyer.
- **Visibilitas Buyer:** Buyer dapat memantau linimasa status pelayaran, lokasi terkini kapal, dan mengunduh berkas ekspor resmi (Bill of Lading, Commercial Invoice, Packing List, Certificate of Origin, COA).

### TAHAP 9 — PENYELESAIAN PESANAN (COMPLETED)
- **Pemicu:** Ketika status pengiriman kargo kapal diperbarui mencapai `delivered`, status pesanan pada `orders` secara otomatis diperbarui menjadi `completed`.
