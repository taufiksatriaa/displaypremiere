# Display Video Management System

Sistem manajemen video display berbasis Laravel untuk mengelola dan menampilkan video secara digital.

## 📋 Deskripsi

Display Video Management System adalah aplikasi web yang memungkinkan admin untuk mengelola video yang akan ditampilkan di layar digital. Sistem ini dilengkapi dengan fitur upload video dengan progress bar, manajemen thumbnail, dan antarmuka admin yang user-friendly.

## ✨ Fitur Utama

### Admin Panel
- 🔐 **Autentikasi Admin** - Login/logout yang aman
- 📹 **Manajemen Video** - Upload, edit, dan hapus video
- 🖼️ **Manajemen Thumbnail** - Upload dan preview thumbnail
- 📊 **Progress Bar Upload** - Real-time progress saat upload video
- 👥 **Manajemen User** - Kelola akun admin
- 🏥 **Manajemen Dokter** - Data dokter
- 🏢 **Manajemen Ruangan** - Data ruangan
- 📅 **Manajemen Jadwal** - Penjadwalan

### Display System
- 🖥️ **Tampilan Video** - Interface untuk menampilkan video
- 🔄 **Auto-play** - Pemutaran otomatis
- 📱 **Responsive Design** - Tampilan adaptif

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 10.x
- **Frontend**: Bootstrap 5, JavaScript
- **Database**: MySQL
- **Server**: Apache (XAMPP)
- **Icons**: Font Awesome
- **Styling**: CSS3, Bootstrap

## 📋 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Apache/Nginx
- Node.js & NPM (opsional)
- XAMPP (untuk development)

## 🚀 Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd display
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=display_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Database Setup
```bash
# Buat database
mysql -u root -p
CREATE DATABASE display_db;
exit

# Jalankan migrasi
php artisan migrate

# Jalankan seeder (opsional)
php artisan db:seed
```

### 6. Storage Link
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 📁 Struktur Proyek
