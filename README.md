# VetCare — Sistem Informasi Klinik Hewan

VetCare membantu tim klinik mengelola pasien hewan, pemilik, jadwal pemeriksaan, rekam medis, serta laporan operasional. Aplikasi dibuat dengan Laravel 12, Blade, Bootstrap 5, dan MySQL.

## Fitur

- Login dan logout dengan pembatasan akses berdasarkan peran.
- Peran staf: administrator, dokter hewan, dan resepsionis.
- Dashboard berisi jumlah pasien, pemilik, pemeriksaan hari ini, pendapatan, grafik, dan jadwal harian.
- Kelola data pemilik, hewan, spesies, ras, pemeriksaan, hasil laboratorium, vaksinasi, resep, dan akun pengguna.
- Pencarian data serta penyaringan pemeriksaan berdasarkan status.
- Laporan pemeriksaan dan ekspor PDF.
- Riwayat klinis pasien untuk melihat catatan perawatan yang berkaitan.
- Pemeriksaan tidak dapat dijadwalkan dalam jarak kurang dari 30 menit untuk dokter yang sama; jadwal yang dibatalkan tidak memblokir waktu.
- Antarmuka responsif dengan navigasi yang dapat dibuka pada layar ponsel.

## Peran dan akses

| Fitur | Admin | Dokter hewan | Resepsionis |
|---|---:|---:|---:|
| Dashboard, pasien, pemilik, pemeriksaan, data referensi, dan laporan | Ya | Ya | Ya |
| Vaksinasi dan resep | Ya | Ya | Tidak |
| Pengelolaan akun pengguna | Ya | Tidak | Tidak |

Rute aplikasi dilindungi autentikasi dan pemeriksaan status akun. Pemeriksaan hak akses dilakukan di server, bukan hanya dengan menyembunyikan menu.

## Struktur data

Database memiliki tabel pengguna, pemilik, spesies, ras, hewan, pemeriksaan, hasil laboratorium, vaksinasi, resep, dan item resep, selain tabel infrastruktur Laravel. Relasi Eloquent menghubungkan pemilik dengan hewan, spesies dengan ras dan hewan, hewan dengan pemeriksaan, serta pemeriksaan dengan dokter dan resep.

## Penerapan Konsep PBO

VetCare menerapkan konsep Pemrograman Berorientasi Objek melalui kelas domain dan service yang menangani logika bisnis aplikasi.

| Konsep | Penerapan di VetCare |
|---|---|
| Class | `AbstractSchedulePolicy`, `ConsultationSchedulePolicy`, `ExtendedSchedulePolicy`, `ConsultationService`, dan `ScheduleConflictException`. |
| Object | Objek kebijakan jadwal dan service pemeriksaan yang digunakan aplikasi. |
| Property | Properti `$minimumGapMinutes` pada `AbstractSchedulePolicy`. |
| Method | `hasConflict()`, `create()`, dan `update()` untuk menjalankan proses bisnis. |
| Constructor | `__construct()` menginisialisasi jarak minimum jadwal dan dependensi service. |
| Destructor | `__destruct()` pada `ConsultationService`. |
| Encapsulation | Properti jarak minimum dibuat `private` dan diakses melalui getter serta setter. |
| Inheritance | `ConsultationSchedulePolicy` dan `ExtendedSchedulePolicy` mewarisi `AbstractSchedulePolicy`. |
| Polymorphism | Kedua kelas turunan menyediakan implementasi masing-masing untuk method `hasConflict()`. |
| Abstraction | `AbstractSchedulePolicy` merupakan kelas abstrak yang menetapkan perilaku kebijakan jadwal. |
| Interface | `ScheduleConflictPolicy` menjadi kontrak untuk pemeriksaan bentrok jadwal. |
| Static | Method `AbstractSchedulePolicy::standard()` membuat kebijakan jadwal standar. |
| Final | `ConsultationSchedulePolicy` dan `ExtendedSchedulePolicy` menggunakan deklarasi `final`. |
| Trait | `ConsultationStatusTrait` menyediakan method untuk memeriksa status pemeriksaan dan digunakan oleh model `Consultation`. |
| Exception Handling | `ScheduleConflictException` menangani kesalahan bentrok jadwal menggunakan `try-catch`. |
| Object dan Database Relations | Model `Consultation` memiliki relasi Eloquent dengan `Animal`, `User`, dan `Prescription`. |
| MVC dan Service Layer | Controller menangani permintaan, Model mengelola data, View menampilkan halaman, dan `ConsultationService` menangani logika bisnis pemeriksaan. |

### Lokasi Kode PBO

- `app/Domain/Consultations/` — kelas abstrak, interface, implementasi kebijakan jadwal, dan custom exception.
- `app/Services/ConsultationService.php` — service pemeriksaan.
- `app/Traits/ConsultationStatusTrait.php` — trait status pemeriksaan.
- `app/Models/Consultation.php` — model dan relasi database.
- `app/Providers/AppServiceProvider.php` — pengaturan implementasi kebijakan melalui service container.

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, Node.js/npm, dan MySQL.

1. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

2. Buat berkas `.env`, lalu isi konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`).

3. Buat kunci aplikasi dan jalankan migrasi:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Build aset dan jalankan server:

   ```bash
   npm run build
   php artisan serve
   ```

   Buka `http://localhost:8000`.

   Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

### Akun contoh

Seeder menyediakan akun untuk uji coba lokal. Ganti kata sandi akun contoh sebelum aplikasi digunakan di lingkungan publik.

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@clinica.test` | `12345678` |
| Dokter hewan | `veterinario@clinica.test` | `12345678` |
| Resepsionis | `recepcao@clinica.test` | `12345678` |

## Pengujian

```bash
php artisan test
```

## Teknologi

- PHP 8.2.12
- Laravel 12.65.0
- MariaDB 10.4.32
- Blade
- Bootstrap 5
- HTML, CSS, dan JavaScript

## Fitur Aplikasi

### 1. Dashboard
- Ringkasan data pemilik dan pasien hewan.
- Informasi pemeriksaan hari ini.
- Ringkasan pendapatan klinik.
- Grafik aktivitas pemeriksaan dan pasien berdasarkan spesies.

### 2. Manajemen Data
- Pengelolaan data pasien hewan.
- Pengelolaan data pemilik.
- Pengelolaan spesies dan ras hewan.
- Pengelolaan data pengguna.

### 3. Pelayanan Klinik
- Pengelolaan jadwal dan pemeriksaan.
- Pencatatan pemeriksaan laboratorium.
- Pengelolaan vaksinasi.
- Pengelolaan resep obat.

### 4. Laporan
- Laporan pemeriksaan klinik.
- Filter berdasarkan tanggal, status, dan dokter hewan.
- Ekspor laporan ke PDF.

### 5. Administrasi
- Pengaturan peran pengguna.
- Pengelolaan status akun.
- Pencarian pengguna.

## Identitas Pengembang

- Nama: Ika Rahmi Nur Azizah
- NPM: 2025606601022
- Kelas: A
- Semester: 3
- Program Studi: Sistem dan Teknologi Informasi
- Universitas: UMPRI

## Video Demo Project

Video demonstrasi dan penjelasan project VetCare:

https://youtu.be/d9_XCvD3phk