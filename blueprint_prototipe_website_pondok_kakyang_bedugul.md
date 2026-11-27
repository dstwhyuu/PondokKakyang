  # Blueprint Prototipe Website & Sistem Booking

**Target Klien:** Pondok Kakyang Bedugul (Candikuning, Baturiti, Bali)

**Tipe Proyek:** Company Profile + Direct Booking (Midtrans Snap Sandbox) + Mini Admin Dashboard

**Tech Stack:** Laravel + MySQL + Tailwind CSS

## 1. Konteks Bisnis & Peluang

Berdasarkan riset digital terhadap Pondok Kakyang Bedugul:

* **Masalah Utama:** Link website di bio Instagram (`@pondokkakyang`) saat ini menggunakan domain `.netlify.app` dalam kondisi *paused* (mencapai *usage limit*). Hal ini menurunkan kredibilitas dan membuang potensi tamu dari promosi *influencer*.

* **Kehadiran Platform Saat Ini:** Baru terdaftar di **Agoda** (dengan ejaan *"Pondok kakiang"*) beserta situs afiliasinya, **Google Maps**, dan **Instagram/WhatsApp**. Belum tersebar di OTA besar lain (Booking.com, Traveloka, Tiket.com, Airbnb).

* **Nilai Jual Prototipe:**

  1. Memperbaiki citra digital dengan *landing page* profesional dan domain resmi.

  2. Menyediakan jalur *direct booking* agar penginapan bisa menerima reservasi tanpa potongan komisi OTA (\~15–20%).

  3. Menunjukkan solusi pencegahan *double booking* terhadap pesanan yang masuk dari Agoda/WhatsApp.

## 2. Tech Stack & Tools

| Komponen | Teknologi / Tool | Alasan Penggunaan | 
| ----- | ----- | ----- | 
| **Backend & Framework** | **Laravel (PHP 8.2+)** | *Batteries-included*, dokumentasi Midtrans melimpah, biaya *shared hosting* lokal murah saat nanti masuk tahap produksi. | 
| **Frontend & Styling** | **Blade + Tailwind CSS** (+ Alpine.js / Livewire opsional) | Ringan, SEO-friendly (*server-rendered*), cepat dikerjakan, dan responsif untuk tampilan *mobile*. | 
| **Admin Panel** | **FilamentPHP** (atau Blade kustom) | Mempercepat pembuatan CRUD kamar, tabel pesanan, dan blokir tanggal dalam hitungan jam. | 
| **Database** | **MySQL** | Standar industri lokal, sangat kompatibel dengan *shared hosting* maupun VPS. | 
| **Payment Gateway** | **Midtrans Snap (Sandbox)** via `midtrans/midtrans-php` | Gratis untuk simulasi pembayaran lengkap (QRIS, Virtual Account, E-Wallet) tanpa perlu legalitas perusahaan di tahap demo. | 
| **Demo & Tunneling** | **Ngrok** atau **Cloudflare Tunnel** | Membuka akses *localhost* via HTTPS publik agar klien bisa mencoba langsung di HP dan *webhook* Midtrans bisa berjalan. | 

## 3. Daftar Fitur Prototipe (MVP)

### A. Halaman Pengunjung (Company Profile & Branding)

* **Hero Section + Widget Cek Tanggal:** Foto unggulan penginapan, *headline* menarik, dan *form* cepat pilih tanggal *check-in*, *check-out*, serta tombol **"Cek Ketersediaan"**.

* **Katalog Kamar / Pondok:** Daftar tipe kamar, foto utama, harga per malam, kapasitas maksimal tamu, daftar fasilitas, dan tombol **"Pesan Kamar Ini"**.

* **Detail Kamar & Galeri:** Slider foto kamar, deskripsi lengkap, fasilitas, dan form reservasi.

* **Ulasan Tamu (*Social Proof*):** Menampilkan 3–4 ulasan asli bintang 5 dari Google Maps.

* **Lokasi & Peta Interaktif:** *Embed* Google Maps lokasi Pondok Kakyang + jarak ke objek wisata sekitar (Danau Beratan, Kebun Raya Bedugul).

* **Floating WhatsApp Button:** Tombol WA melayang untuk tamu yang ingin bertanya manual.

### B. Alur Booking & Pembayaran (Guest Checkout + Midtrans)

* **Validasi Ketersediaan Tanggal:** Cek bentrok tanggal secara otomatis ke tabel `bookings` dan `blocked_dates`.

* **Kalkulasi Harga Otomatis:** Menghitung jumlah malam $\times$ harga kamar secara otomatis.

* **Form Data Tamu (*Guest Checkout*):** Nama lengkap, nomor WhatsApp, email, dan permintaan khusus (tanpa perlu registrasi/login tamu).

* **Pembayaran Midtrans Snap:** Menampilkan *popup* pembayaran resmi Midtrans (Sandbox).

* **Webhook Update Status:** Mengubah status pembayaran di database secara otomatis dari `pending` ke `paid` saat simulasi pembayaran sukses.

* **Halaman Invoice / Bukti Booking:** Menampilkan kode booking unik (misal `PKB-20261125-001`), status lunas, tombol cetak, dan tombol **"Konfirmasi ke WhatsApp Admin"** dengan format pesan otomatis.

### C. Mini Dashboard Admin

* **Autentikasi Admin:** Login khusus pemilik/resepsionis.

* **Ringkasan Statistik:** Total pesanan masuk, pesanan lunas bulan ini, dan estimasi pendapatan.

* **Manajemen Pesanan:** Daftar tamu, status pembayaran, dan aksi ubah status manual.

* **Manajemen Kamar (CRUD):** Tambah, ubah, hapus kamar, harga, fasilitas, dan upload foto galeri.

* **Blokir Tanggal Manual (*Anti-Double Booking*):** Admin dapat menandai rentang tanggal sebagai terisi dengan keterangan sumber (`agoda`, `whatsapp`, `maintenance`, `manual`).

### D. Fitur yang Ditunda (Dijadikan *Upsell* Saat Negosiasi)

* Registrasi/login akun tamu.

* Sinkronisasi kalender iCal otomatis dengan Agoda (dibahas setelah tahu apakah mereka pakai *Agoda Homes* atau *Agoda YCS*).

* Notifikasi WhatsApp otomatis via API berbayar (Fonnte / Wablas).

* Sistem voucher diskon, manajemen stok multi-unit per tipe, dan multi-bahasa (ID/EN).

## 4. Alur Sistem (System Flow)

### A. Alur Booking & Pembayaran Midtrans

1. Tamu memilih tanggal *check-in* & *check-out*, lalu memilih kamar.

2. Sistem memvalidasi ketersediaan tanggal terhadap `bookings` (`pending`/`paid`) dan `blocked_dates`.

3. Jika tersedia, tamu mengisi data diri (*guest checkout*) dan menekan **"Bayar Sekarang"**.

4. Laravel membuat *record* baru di tabel `bookings` dengan status `pending` dan `booking_code` unik.

5. Laravel memanggil Midtrans Snap API untuk meminta `snap_token`, menyimpannya ke database, lalu mengirimkannya ke tampilan *frontend*.

6. *Popup* Midtrans Snap terbuka; tamu melakukan pembayaran (di tahap demo menggunakan *Midtrans Payment Simulator*).

7. Midtrans mengirimkan *HTTP POST Notification (Webhook)* ke *endpoint* Laravel (`/api/midtrans/webhook`).

8. Laravel memverifikasi *signature key* Midtrans, lalu memperbarui `payment_status` menjadi `paid`, mengisi `payment_method` dan `paid_at`.

9. Tamu diarahkan ke halaman Invoice dengan status **Lunas** dan tombol konfirmasi ke WhatsApp admin.

### B. Alur Pencegahan *Double Booking* (Agoda / WA)

1. Pemilik menerima pesanan dari Agoda atau WhatsApp.

2. Pemilik membuka *Dashboard Admin* $\rightarrow$ menu **Blokir Tanggal**.

3. Pemilik memilih kamar, tanggal *check-in/out*, sumber (`agoda`/`whatsapp`), dan catatan.

4. Tanggal tersebut otomatis tidak bisa dipesan lagi oleh pengunjung website.

## 5. Struktur Database MySQL

### Relasi Antar Tabel

* `rooms` **1 — N** `room_images`

* `rooms` **1 — N** `bookings`

* `rooms` **1 — N** `blocked_dates`

### 1. Tabel `users` (Admin)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Admin | 
| `name` | `VARCHAR(255)` | NOT NULL | Nama admin/pemilik | 
| `email` | `VARCHAR(255)` | UNIQUE, NOT NULL | Email login | 
| `password` | `VARCHAR(255)` | NOT NULL | Password hash | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps bawaan | 

### 2. Tabel `rooms` (Katalog Kamar)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Kamar | 
| `name` | `VARCHAR(150)` | NOT NULL | Nama kamar/pondok | 
| `slug` | `VARCHAR(150)` | UNIQUE, NOT NULL | URL friendly slug | 
| `description` | `TEXT` | NOT NULL | Deskripsi kamar | 
| `price_per_night` | `BIGINT UNSIGNED` | NOT NULL | Harga per malam (Rupiah) | 
| `max_guests` | `TINYINT UNSIGNED` | Default `2` | Kapasitas maksimal tamu | 
| `facilities` | `JSON` | Nullable | Array fasilitas (`["Wi-Fi", "Air Hangat"]`) | 
| `thumbnail` | `VARCHAR(255)` | Nullable | Path gambar utama | 
| `is_active` | `BOOLEAN` | Default `true` | Status tampil di website | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps | 

### 3. Tabel `room_images` (Galeri Kamar)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Foto | 
| `room_id` | `BIGINT UNSIGNED` | FK (`rooms.id`), Cascade | Relasi kamar | 
| `image_path` | `VARCHAR(255)` | NOT NULL | Path file di storage | 
| `sort_order` | `TINYINT UNSIGNED` | Default `0` | Urutan tampil | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps | 

### 4. Tabel `bookings` (Transaksi & Midtrans)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Transaksi | 
| `booking_code` | `VARCHAR(50)` | UNIQUE, NOT NULL | Kode booking & `order_id` Midtrans | 
| `room_id` | `BIGINT UNSIGNED` | FK (`rooms.id`), Restrict | Kamar yang dipesan | 
| `guest_name` | `VARCHAR(150)` | NOT NULL | Nama tamu | 
| `guest_email` | `VARCHAR(150)` | NOT NULL | Email tamu | 
| `guest_phone` | `VARCHAR(30)` | NOT NULL | Nomor WA tamu | 
| `special_requests` | `TEXT` | Nullable | Catatan tambahan | 
| `check_in` | `DATE` | NOT NULL | Tanggal masuk | 
| `check_out` | `DATE` | NOT NULL | Tanggal keluar | 
| `total_nights` | `TINYINT UNSIGNED` | NOT NULL | Jumlah malam | 
| `total_price` | `BIGINT UNSIGNED` | NOT NULL | Total tagihan | 
| `payment_status` | `ENUM` | Default `'pending'` | `'pending'`, `'paid'`, `'expired'`, `'cancelled'` | 
| `payment_method` | `VARCHAR(50)` | Nullable | Diisi dari webhook Midtrans | 
| `snap_token` | `VARCHAR(255)` | Nullable | Token Midtrans Snap | 
| `paid_at` | `TIMESTAMP` | Nullable | Waktu pembayaran lunas | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps | 

### 5. Tabel `blocked_dates` (Blokir Tanggal Manual)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Blokir | 
| `room_id` | `BIGINT UNSIGNED` | FK (`rooms.id`), Cascade | Kamar yang diblokir | 
| `start_date` | `DATE` | NOT NULL | Tanggal mulai terisi | 
| `end_date` | `DATE` | NOT NULL | Tanggal selesai terisi | 
| `source` | `ENUM` | Default `'manual'` | `'agoda'`, `'whatsapp'`, `'maintenance'`, `'manual'` | 
| `notes` | `VARCHAR(255)` | Nullable | Keterangan tambahan | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps | 

### 6. Tabel `reviews` (Opsional — Ulasan Tamu)

| Kolom | Tipe Data | Atribut | Keterangan | 
| ----- | ----- | ----- | ----- | 
| `id` | `BIGINT UNSIGNED` | PK, AI | ID Ulasan | 
| `guest_name` | `VARCHAR(100)` | NOT NULL | Nama pengulas | 
| `rating` | `TINYINT UNSIGNED` | NOT NULL | Nilai 1–5 | 
| `comment` | `TEXT` | NOT NULL | Isi ulasan | 
| `source` | `VARCHAR(50)` | Default `'Google Maps'` | Sumber ulasan | 
| `is_featured` | `BOOLEAN` | Default `true` | Tampilkan di beranda | 
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable | Timestamps | 

### Logika Validasi Tanggal Bentrok (*Overlap Check*)

Kamar dinyatakan **tidak tersedia** jika ada jadwal di `bookings` (`pending` atau `paid`) **atau** `blocked_dates` yang memenuhi kondisi:

$$
\text{existing\_check\_in} < \text{requested\_check\_out} \quad \land \quad \text{existing\_check\_out} > \text{requested\_check\_in}
$$

Implementasi Eloquent di Laravel:

```
$isBooked = Booking::where('room_id', $roomId)
    ->whereIn('payment_status', ['pending', 'paid'])
    ->where('check_in', '<', $request->check_out)
    ->where('check_out', '>', $request->check_in)
    ->exists();

$isBlocked = BlockedDate::where('room_id', $roomId)
    ->where('start_date', '<', $request->check_out)
    ->where('end_date', '>', $request->check_in)
    ->exists();

if ($isBooked || $isBlocked) {
    return back()->withErrors(['date' => 'Kamar tidak tersedia pada tanggal yang dipilih.']);
}

```

## 6. Rancangan Routing (Laravel)

### Web Routes (`routes/web.php`)

* `GET /` $\rightarrow$ Halaman utama (*Landing Page*, katalog kamar, ulasan, peta).

* `GET /availability` $\rightarrow$ Hasil pencarian kamar yang tersedia berdasarkan `check_in` & `check_out`.

* `GET /rooms/{room:slug}` $\rightarrow$ Halaman detail kamar & form booking.

* `POST /bookings` $\rightarrow$ Proses validasi tanggal, simpan booking, & generate `snap_token` Midtrans.

* `GET /bookings/{booking:booking_code}` $\rightarrow$ Halaman pembayaran Snap / Invoice bukti booking.

### Webhook Route (`routes/api.php`)

* `POST /api/midtrans/webhook` $\rightarrow$ Menerima notifikasi status pembayaran dari server Midtrans *(bebas dari CSRF token karena berada di `api.php`)*.

### Admin Routes (`/admin`)

* Dikelola otomatis jika menggunakan **FilamentPHP**, atau menggunakan grup route `middleware('auth')` untuk:

  * `/admin/dashboard`

  * `/admin/rooms` (CRUD)

  * `/admin/bookings` (List & Update Status)

  * `/admin/blocked-dates` (CRUD Blokir Tanggal)

## 7. Catatan Konfigurasi Midtrans Sandbox

1. Daftar akun di [Midtrans Dashboard](https://dashboard.midtrans.com/) dan pastikan mode berada di **Sandbox**.

2. Install SDK resmi PHP:

   ```
   composer require midtrans/midtrans-php
   
   ```

3. Tambahkan kredensial ke file `.env`:

   ```
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANITIZED=true
   MIDTRANS_IS_3DS=true
   
   ```

4. Pada *frontend* halaman checkout/invoice, muat skrip Snap Sandbox:

   ```
   <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
   
   ```

5. Saat demo dengan Ngrok/Cloudflare Tunnel, masukkan URL publik `https://domain-ngrok-kamu/api/midtrans/webhook` ke menu **Settings** $\rightarrow$ **Configuration** $\rightarrow$ **Payment Notification URL** di Dashboard Midtrans Sandbox.

## 8. Roadmap Pengerjaan (Target 4–5 Hari)

* **Hari 1 — Setup & Database:** Inisialisasi proyek Laravel, install Tailwind CSS & `midtrans-php`, buat seluruh *migration*, *model*, relasi, dan *seeder* dummy (3 tipe kamar Pondok Kakyang + 4 ulasan Google Maps).

* **Hari 2 — Landing Page & Katalog:** Bangun tampilan *Hero*, *widget* cek tanggal, kartu kamar, galeri, ulasan, peta Google Maps, dan tombol WA melayang. Pastikan tampilan **mobile-first** sangat rapi.

* **Hari 3 — Mesin Booking & Midtrans:** Buat logika cek ketersediaan tanggal, kalkulasi malam & harga, integrasi Midtrans Snap, *webhook handler*, dan halaman Invoice. Tes dengan Midtrans Payment Simulator via Ngrok.

* **Hari 4 — Mini Dashboard Admin:** Setup FilamentPHP (atau Blade admin) untuk kelola kamar, pantau transaksi, dan fitur **Blokir Tanggal Manual**.

* **Hari 5 — Polish & Persiapan Pitching:** Rapikan bug tampilan HP, rekam video *screen recording* (30–60 detik) dari alur *landing page* sampai simulasi bayar sukses, lalu kirim penawaran ke WhatsApp/DM Pondok Kakyang.

## 9. Strategi Pitching ke Klien

1. **Pesan Pembuka (Berbasis Solusi):** Informasikan bahwa link `.netlify.app` di bio Instagram mereka sedang *paused/error*, sehingga sayang jika pengunjung dari konten *influencer* tidak bisa membukanya.

2. **Tunjukkan Hasil Nyata:** Kirim video *screen recording* prototipe (atau minta izin terlebih dahulu untuk mengirimkannya).

3. **Tawarkan 2 Pilihan Paket Saat Negosiasi:**

   * **Paket 1 (Company Profile + Smart WA Booking):** Harga paling terjangkau, langsung ganti domain `.com`/`.id`, tombol booking langsung mengarah ke WA admin dengan format pesan rapi.

   * **Paket 2 (Full Direct Booking + Midtrans + Admin Dashboard):** Seperti prototipe yang didemokan, lengkap dengan *dashboard* blokir tanggal untuk mencegah *double booking* dari Agoda.