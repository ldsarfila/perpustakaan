# 📚 Smart Library - Sistem Manajemen Perpustakaan Digital

Sistem manajemen perpustakaan modern berbasis web dengan arsitektur scalable, clean code, dan siap production.

## 🧱 Stack Teknologi

- **Backend**: Laravel 13 (PHP 8.5+)
- **Database**: MySQL
- **Frontend**: Blade + TailwindCSS + Alpine.js
- **Auth**: Laravel Breeze / Sanctum
- **PDF**: barryvdh/laravel-dompdf
- **QR Code**: simplesoftwareio/simple-qrcode
- **Export Excel**: maatwebsite/excel

## 📁 Fitur Utama

### 1. 🔐 Auth & Role (RBAC)
- Login / Logout
- Role-Based Access Control (Super Admin, Admin, Petugas, Anggota)
- Manajemen user dengan hak akses granular

### 2. 📊 Dashboard Interaktif
- Statistik real-time (total buku, dipinjam, tersedia, anggota)
- Grafik peminjaman (Chart.js)
- Notifikasi keterlambatan
- Transaksi terbaru

### 3. 📚 Manajemen Buku
- CRUD buku lengkap
- Kategori dan rak
- ISBN, penulis, penerbit
- Upload cover buku
- Stok dan kondisi

### 4. 👤 Anggota & QR Code
- CRUD anggota
- Generate kartu anggota otomatis
- QR Code unik untuk setiap anggota
- Cetak kartu PDF

### 5. 🔁 Transaksi Pinjam-Kembali
- Peminjaman dan pengembalian
- Scan QR untuk transaksi cepat
- Denda otomatis
- Status tracking

### 6. 💰 Keuangan & Laporan
- Catat denda dan pemasukan
- Export PDF dan Excel
- Laporan lengkap

### 7. 📅 Agenda & Notulensi
- CRUD agenda rapat
- Upload dokumen
- Cetak notulensi PDF

### 8. 🟢 WhatsApp Notification
- Notifikasi jatuh tempo
- Reminder keterlambatan
- Integrasi WA Gateway

## 🚀 Instalasi

### Prasyarat
- PHP 8.5+
- Composer
- MySQL 8.0+
- Node.js & NPM

### Langkah Instalasi

```bash
# Clone repository
git clone <repository-url>
cd library-system

# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Configure database di file .env
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate --seed

# Build assets
npm run build

# Start development server
php artisan serve
```

## 📦 Struktur Database

Tabel utama:
- `users` - User sistem
- `roles` - Role RBAC
- `permissions` - Permissions
- `books` - Data buku
- `categories` - Kategori buku
- `racks` - Rak/lokasi
- `members` - Anggota perpustakaan
- `transactions` - Transaksi pinjam-kembali
- `fines` - Denda
- `payments` - Pembayaran
- `agendas` - Agenda rapat
- `settings` - Pengaturan sistem

## 🎯 Default Credentials

Setelah seeding:
- **Email**: admin@library.com
- **Password**: password

## 📸 Screenshots

Dashboard, Manajemen Buku, Transaksi, dll.

## 🛠️ Development

```bash
# Run in development mode
npm run dev

# Run tests
php artisan test

# Clear caches
php artisan optimize:clear
```

## 📄 License

MIT License

---

**Smart Library** - Membangun perpustakaan digital masa depan! 📚✨
