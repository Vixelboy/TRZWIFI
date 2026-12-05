# Panduan Pemasangan TRZ WiFi di MikroTik v6

Ikuti 5 langkah di bawah ini secara berurutan di **Winbox** agar WiFi langsung masuk ke halaman login, pembayaran QRIS/DANA & upload bukti lancar, dan kode voucher bisa dipakai.

---

## 1. Upload File ke MikroTik
1. Buka **Winbox** → masuk ke router MikroTik → buka menu **Files**.
2. Upload dan **timpa (replace)** file-file berikut ke dalam folder **`hotspot`**:
   - `login.html`
   - `rlogin.html` *(wajib agar tidak macet putih di `www.google.com`)*
   - `redirect.html`
   - `alogin.html`
   - `error.html`
   - `logout.html`
   - `status.html`
   - `md5.js` *(wajib agar login kode voucher berhasil)*
   - `vouchers.js`
   - `supabase-config.js` *(wajib agar terhubung ke database & admin)*
   - `Qris.jpeg` dan `qris_banner.jpeg`
   - `admin.html` *(opsional, jika ingin buka admin dari WiFi)*

*(File lain seperti `backend/`, `inline_qr.py`, `supabase_setup.sql`, dan `PANDUAN_MIKROTIK.md` tidak perlu di-upload ke MikroTik).*

---

## 2. Atur Hotspot Server Profile (WAJIB!)
1. Buka **IP → Hotspot → Server Profiles**.
2. Klik 2x profile Hotspot yang aktif (misalnya `hsprof1`).
3. Tab **General**:
   - **HTML Directory**: `hotspot`
4. Tab **Login**:
   - **CENTANG**: `HTTP CHAP` dan `HTTP PAP`
   - **JANGAN CENTANG**: `HTTPS` *(jika dicentang, HP Android akan macet loading putih terus)*
5. Klik **OK**.

---

## 3. Buka Akses Supabase & WhatsApp di Walled Garden (WAJIB!)
Agar HP pelanggan bisa mengirim bukti bayar ke Supabase dan membuka WhatsApp **sebelum login**, buka **New Terminal** di Winbox, lalu copy-paste perintah berikut dan tekan **Enter**:

```routeros
/ip hotspot walled-garden
add dst-host=*.supabase.co action=allow comment="Allow Supabase TRZ WiFi"
add dst-host=*wa.me* action=allow comment="Allow WhatsApp"
add dst-host=*whatsapp.com* action=allow comment="Allow WhatsApp"
add dst-host=*whatsapp.net* action=allow comment="Allow WhatsApp"
```

---

## 4. Samakan Kode Voucher di Admin & MikroTik
Setiap kode voucher yang Anda masukkan ke **Admin** (`https://trzwifivc.vercel.app/admin.html`) juga harus terdaftar di MikroTik (**IP → Hotspot → Users** atau **Mikhmon**):
- **Name** = Kode Voucher (contoh: `TRZ-1A2B`)
- **Password** = Samakan dengan Name (`TRZ-1A2B`)
- **Profile** = Sesuaikan durasi paketnya (`1 Jam`, `3 Jam`, `1 Hari`, `7 Hari`)

---

## 5. Cara Tes di HP
1. **Lupakan / Forget** jaringan WiFi di HP, lalu sambungkan ulang.
2. Halaman **TRZ WiFi** otomatis terbuka.
3. Pilih paket → bayar QRIS / Transfer DANA (`0878-9843-7850`) → **Upload Bukti Pembayaran** → kode voucher keluar.
4. Klik **Salin Kode** → klik **Masukkan Kode** → tempel di halaman awal → klik **AKTIFKAN WIFI** → internet langsung berjalan.
