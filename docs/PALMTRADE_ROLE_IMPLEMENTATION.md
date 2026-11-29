# Implementasi Role & Hak Akses PalmTrade (RBAC)

## 1. Definisi & Konsep Role

Aplikasi **PalmTrade — Indonesian Palm Oil Export & Trading Platform** memiliki 3 (tiga) role pengguna yang terpisah dengan batasan hak akses yang ditegakkan di level backend:

| Role | Representasi Pengguna | Cakupan Akses & Tanggung Jawab |
| --- | --- | --- |
| **`admin`** | **Admin / Seller (Eksportir)** | Pihak pengelola utama sekaligus representasi eksportir kelapa sawit Indonesia. Memiliki kendali penuh atas katalog komoditas, penerbitan penawaran resmi (quotation offer), negosiasi, verifikasi pembayaran, penjadwalan kargo/pelayaran, upload dokumen ekspor, pelaporan analitik, dan manajemen akun staf. |
| **`buyer`** | **Buyer / Importer (Pembeli)** | Perusahaan pembeli atau importir internasional. Memiliki akses untuk mendaftar akun publik, mengelola profil bisnis, menelusuri katalog komoditas, mengajukan RFQ, menerima/menolak/counter penawaran, mengunggah bukti pembayaran, mengunduh dokumen ekspor, dan memantau status tracking kargo pesanan miliknya sendiri. |
| **`sales_representative`** | **Sales Representative (Koordinator Penjualan)** | Staf representasi penjualan dan koordinator transaksi yang bertugas memantau alur transaksi dan melakukan follow-up. Berfokus pada koordinasi operasional pipeline perdagangan. |

> **Catatan Penting Desain:**
> Sesuai ketentuan arsitektur PalmTrade, role Admin dan Seller disatukan sebagai satu kesatuan (`admin`). Sales Representative dikelola dan dibuat langsung oleh Admin, tanpa registrasi publik.

---

## 2. Hak Akses & Batasan Ketat Sales Representative

Sales Representative dirancang sebagai koordinator komunikasi dan monitoring dengan prinsip keamanan **Least Privilege**:

### Hak Akses:
- **Dashboard Overview:** Memantau ringkasan pipeline RFQ aktif, negosiasi, order berjalan, dan status kapal.
- **RFQ Monitoring:** Memantau permintaan penawaran masuk dari buyer (nomor RFQ, perusahaan, negara tujuan, status).
- **Negotiation Monitoring:** Memantau tahap negosiasi dan riwayat versi penawaran.
- **Order Monitoring:** Memantau status pesanan (menunggu pembayaran, diproses tangki, dalam pengapalan, selesai).
- **Shipment Monitoring:** Memantau status pelayaran dan lokasi milestone kargo.
- **Follow-up Activity:** Daftar aksi operasional (RFQ yang membutuhkan tanggapan, order yang menunggu konfirmasi remittance, kapal dalam perjalanan).
- **Profile:** Mengelola data profil diri dan kredensial kata sandi.

### Batasan Mutlak (Enforced at Backend):
- **Tidak menentukan harga akhir** maupun membuat/mengubah harga penawaran atas nama seller.
- **Tidak memverifikasi atau menolak pembayaran** (route `admin.payments.verify` dilindungi middleware `role:admin`).
- **Tidak menghapus produk** maupun mengelola master data produk.
- **Tidak memiliki akses ke modul admin** (diblokir dengan HTTP 403 Forbidden).
- **Tidak memiliki relasi assignment spekulatif** tanpa persetujuan arsitektur.

---

## 3. Matriks Hak Akses Modul (Role-Based Access Control)

| Modul / Fitur | Admin / Seller | Buyer / Importer | Sales Representative | Pengunjung Publik |
| --- | :---: | :---: | :---: | :---: |
| Katalog & Detail Produk Publik | View | View | View | View |
| Registrasi Akun Publik | - | Create (Self) | - | - |
| Login & Autentikasi | Yes (Ke `/admin/dashboard`) | Yes (Ke `/buyer/dashboard`) | Yes (Ke `/sales/dashboard`) | Yes |
| Profil Perusahaan / Akun | Manage (`/admin/profile`) | Manage (`/buyer/profile`) | Manage (`/sales/profile`) | - |
| Manajemen Produk & Kategori | Full CRUD | - | - | - |
| Upload Dokumen Produk (COA/RSPO) | Upload / Delete | View & Download | View | View (Publik) |
| Pengajuan RFQ (Inquiry) | Review Semua | Create & View Milik Sendiri | Monitor | - |
| Penerbitan Penawaran (Offer) | Full Control | - | - | - |
| Negosiasi Penawaran | Accept / Counter | Accept / Counter / Reject | Monitor | - |
| Pembentukan Order Otomatis | Idempotent System | Idempotent System | Monitor | - |
| Upload Bukti Pembayaran | - | Upload (Order Milik Sendiri) | - | - |
| Verifikasi Pembayaran | Verify / Reject | View Status Milik Sendiri | - (Diblokir 403) | - |
| Download Bukti Pembayaran | Download (Semua) | Download (Milik Sendiri) | - (Diblokir 403) | - |
| Upload Dokumen Ekspor (B/L, Inv) | Upload / Delete | Download (Milik Sendiri) | - | - |
| Jadwal & Update Milestone Kapal | Create & Update | View Tracking Milik Sendiri | Monitor Tracking | - |
| Manajemen Buyer | View & Detail | - | - | - |
| Manajemen Sales Representative | Create & Update Status | - | - | - |
| Laporan & CSV Export | View & Export CSV | - | - | - |

---

## 4. Mekanisme Keamanan & Proteksi Akses

1. **Middleware `EnsureUserHasRole` (`role:<role>`):**
   - Memeriksa sesi pengguna aktif, memastikan `is_active === true`, dan mencocokkan role pengguna. Jika tidak cocok, request langsung dihentikan dengan HTTP `403 Forbidden`.
2. **Pemeriksaan Kepemilikan Data (Data Ownership Guard):**
   - Pada controller `BuyerQuotationController`, `BuyerOrderController`, dan `BuyerShipmentController`, setiap akses data diperiksa terhadap `$record->user_id === $request->user()->id`. Buyer lain yang mencoba mengakses URL ID milik buyer lain langsung menerima respon `403 Forbidden`.
3. **Penyimpanan Dokumen Sensitif di Private Disk:**
   - Bukti pembayaran dan dokumen ekspor pesanan disimpan di disk `private` (`storage/app/private`), bukan di `public/storage`. File hanya dapat diunduh melalui controller yang telah memverifikasi otorisasi pengguna.
4. **Proteksi Privilege Escalation:**
   - Registrasi publik secara ketat menetapkan `role = 'buyer'`. Pembuatan akun staf dengan role `sales_representative` hanya dapat dilakukan melalui formulir terproteksi di dashboard Admin (`/admin/sales-representatives`).
