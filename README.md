# Booking System API - Professional Template

Backend API untuk sistem booking (Salon, Rental, Laundry, dll) yang dibangun dengan **Laravel 13** menggunakan **Clean Architecture** (Repository-Service Pattern).

## 🚀 Fitur Utama
- **Clean Architecture**: Pemisahan logika bisnis (Service) dan akses data (Repository).
- **Authentication**: Laravel Sanctum (Token-based).
- **Authorization**: Spatie Laravel Permission (Role: Admin & User).
- **UUID**: Menggunakan UUID sebagai ID utama untuk keamanan.
- **Payment Gateway**: Terintegrasi dengan **Midtrans** (Snap API & Webhook).
- **Booking Logic**: Validasi slot waktu, kapasitas, dan jadwal operasional otomatis.
- **Standardized Response**: Format JSON seragam `{success, message, data}`.

## 🛠 Tech Stack
- Laravel 13
- MySQL
- Midtrans PHP SDK
- Spatie Permission
- Laravel Sanctum

## 📂 Struktur Project
```text
app/
├── Enums/         # Status Booking, Payment, Service
├── Http/
│   ├── Controllers/API/
│   ├── Requests/  # Validasi Form
│   └── Resources/ # Formatting JSON
├── Interfaces/    # Kontrak Repository
├── Repositories/  # Logika Query Database
├── Services/      # Logika Bisnis & Midtrans
└── Traits/        # ApiResponse & HasUuid
```

## ⚙️ Instalasi
1. Clone repository
2. Jalankan `composer install`
3. Copy `.env.example` ke `.env` dan sesuaikan database serta Midtrans Key.
4. Jalankan `php artisan key:generate`
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Jalankan server:
   ```bash
   php artisan serve
   ```

## 🔐 Akun Default (Seeder)
- **Admin**: `admin@bookingsystem.com` / `password`
- **User**: `user@bookingsystem.com` / `password`

## 🔗 Endpoint API Utama
| Method | Endpoint | Deskripsi |
| --- | --- | --- |
| POST | `/api/auth/login` | Login user |
| GET | `/api/services` | Daftar layanan aktif |
| POST | `/api/bookings` | Buat booking baru |
| GET | `/api/payments/checkout/{id}` | Ambil token bayar Midtrans |
| POST | `/api/payments/webhook` | Callback otomatis Midtrans |

---
Dibuat dengan ❤️ untuk template bisnis yang scalable.
