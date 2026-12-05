# Panduan Pemasangan Hotspot TRZ WiFi + Admin Supabase (MikroTik v6)

Panduan lengkap namun ringkas untuk memasang **TRZ WiFi** di MikroTik v6 dengan **Dashboard Admin & Supabase**:
- Saat HP terhubung ke WiFi, halaman pembelian & login otomatis langsung terbuka.
- Paket harga & durasi di halaman user otomatis mengikuti pengaturan dari **`admin.html`**.
- Pelanggan bisa **Bayar QRIS / Transfer DANA (`0878-9843-7850`)** → **Pilih Foto Galeri / Kamera** bukti bayar → bukti tersimpan ke **Supabase** & kode voucher otomatis keluar dari stok.
- Admin memantau penjualan hari ini, riwayat transaksi, foto bukti bayar, stok voucher, dan paket harga di **`admin.html`**.

---

## 1. Setup Supabase (Gratis, Tanpa Server PHP)
1. Buat project baru di [supabase.com](https://supabase.com).
2. Buka menu **SQL Editor → New Query**, lalu copy-paste seluruh isi file **`supabase_setup.sql`** dan klik **Run**.
3. Buka **Project Settings → API**, salin **Project URL** dan **anon public key**.
4. Edit file **`supabase-config.js`**:
   - Isi `SUPABASE_URL` dan `SUPABASE_ANON_KEY`.
   - Ganti `ADMIN_PASSWORD` sesuai keinginan Anda.

---

## 2. Upload File ke MikroTik
1. Buka **Winbox → Files**.
2. Upload dan **timpa (replace)** file berikut ke dalam folder **`hotspot`** di MikroTik:
   - `login.html`
   - `rlogin.html`
   - `redirect.html`
   - `alogin.html`
   - `error.html`
   - `logout.html`
   - `status.html`
   - `md5.js`
   - `vouchers.js`
   - `supabase-config.js` *(wajib ikut di-upload)*
   - `Qris.jpeg` dan `qris_banner.jpeg`

*(File `admin.html` boleh dibuka langsung di laptop/HP admin atau di-hosting terpisah, tidak wajib masuk ke folder `hotspot` MikroTik).*

---

## 3. Atur Hotspot Server Profile (PENTING!)
1. Buka **IP → Hotspot → Server Profiles** → klik 2x profile aktif (misalnya `hsprof1`).
2. Tab **General**: **HTML Directory** = `hotspot`.
3. Tab **Login**:
   - **Centang**: **HTTP CHAP** dan **HTTP PAP**.
   - **JANGAN CENTANG**: **HTTPS** *(agar HP Android tidak macet putih di `www.google.com`)*.
4. Klik **OK**.

---

## 4. Buka Akses Supabase di Walled Garden (WAJIB!)
Agar `login.html` bisa mengambil daftar paket, meng-upload foto bukti bayar, dan mengambil kode voucher dari Supabase **sebelum pelanggan login**, jalankan perintah ini di **New Terminal** Winbox:

```routeros
/ip hotspot walled-garden
add dst-host=*.supabase.co action=allow comment="Allow Supabase TRZ WiFi"
```

---

## 5. Cara Kelola & Tes
1. Buka **`admin.html`** di browser, login dengan `ADMIN_PASSWORD`.
2. Di tab **Atur Paket & Harga**, sesuaikan nama paket, durasi, dan harga.
3. Di tab **Stok Kode Voucher**, masukkan kode voucher (yang juga sudah dibuat di **IP → Hotspot → Users** / Mikhmon dengan `Name` = `Password`).
4. Sambungkan HP ke WiFi → pilih paket → upload bukti bayar (dari Galeri atau Kamera) → kode voucher otomatis keluar & transaksi beserta foto bukti langsung muncul di **`admin.html`**.
