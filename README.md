# 🏘️ ManageRT - Sistem Informasi Manajemen Rukun Tetangga (RT)

**ManageRT** adalah aplikasi berbasis web yang dirancang khusus untuk mendigitalisasi dan mempermudah seluruh proses administrasi serta keuangan di tingkat Rukun Tetangga (RT). Aplikasi ini menghubungkan Pengurus RT dan Warga dalam satu platform yang transparan, cepat, dan mudah diakses.

## ✨ Fitur Utama

- **Sistem Multi-Hak Akses (Multi-Role):** Terbagi menjadi Superadmin (Ketua RT), Admin (Sekretaris), Bendahara, dan Warga.
- **Manajemen Data Warga:** Pendataan terstruktur per Kartu Keluarga (KK) dengan fitur pengurutan warga baru dan verifikasi satu klik.
- **Manajemen Keuangan & Smart Billing:** *Generate* tagihan massal otomatis, fitur *upload* bukti bayar oleh warga, dan verifikasi oleh Bendahara.
- **Pengajuan Surat Mandiri:** Layanan mandiri bagi warga untuk mengajukan surat pengantar (KTP, Domisili, dll) secara *online*.
- **Laporan Otomatis:** Pembuatan dan pencetakan Laporan Keuangan serta Surat Pengantar dalam format PDF.
- **Direktori UMKM:** Wadah bagi warga untuk saling mempromosikan usahanya di lingkungan RT.
- **Dashboard Interaktif:** Visualisasi data demografi dan metrik tren kas RT menggunakan grafik dinamis.
- **Log Aktivitas & Pencadangan:** Fitur keamanan tingkat lanjut untuk memantau riwayat aktivitas pengguna dan *backup database*.

## 💻 Teknologi yang Digunakan

- **Backend:** PHP 8.1, Laravel 10
- **Database:** MySQL
- **Frontend:** Laravel Blade, Tailwind CSS v4, Alpine.js
- **Library Tambahan:**
  - `spatie/laravel-activitylog` (Pencatatan aktivitas)
  - `barryvdh/laravel-dompdf` (Cetak dokumen PDF)
  - `SweetAlert2` (Dialog konfirmasi interaktif)
  - `Chart.js` (Visualisasi data)

## 🚀 Cara Instalasi (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi ManageRT di mesin lokal Anda:

1. **Clone Repository**
   ```bash
   git clone https://github.com/RikyRidwan/manage-rt.git
   cd manage-rt
   ```

2. **Install Dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Pengaturan Environment**
   Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi *database* Anda.
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding (Data Awal)**
   ```bash
   php artisan migrate --seed
   ```

6. **Kompilasi Aset Frontend (Tailwind)**
   ```bash
   npm run build
   # atau untuk mode development: npm run dev
   ```

7. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui `http://localhost:8000`.

## 🤝 Kontribusi

Aplikasi ini dikembangkan untuk mempermudah tata kelola lingkungan masyarakat. Jika Anda ingin berkontribusi, silakan lakukan *Fork* pada repositori ini dan kirimkan *Pull Request*.

## 📄 Lisensi

Proyek ini bersifat *Open Source* dan dapat digunakan secara bebas untuk keperluan pengembangan masyarakat.
