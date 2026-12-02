# TUKANG AJA — Website Konstruksi & Renovasi

Website profil perusahaan jasa konstruksi dan renovasi **TUKANG AJA**, dibangun dengan **Laravel 13** dan **Blade**, menggunakan desain dari Stitch AI dengan Tailwind CSS.

---

## Halaman

| Halaman | URL | Route Name |
|---|---|---|
| Beranda | `/` | `home` |
| Tentang Kami | `/tentang-kami` | `tentang-kami` |
| Layanan | `/layanan` | `layanan` |
| Portofolio | `/portofolio` | `portofolio` |
| Kontak | `/kontak` | `kontak` |

---

## Teknologi

- **Framework**: Laravel 13
- **Template Engine**: Blade
- **CSS**: Tailwind CSS (via CDN)
- **Font**: Manrope & Inter (Google Fonts)
- **Icons**: Material Symbols Outlined (Google)
- **PHP**: 8.3+

---

## Cara Menjalankan Lokal

### Prasyarat

- PHP 8.3+
- Composer
- Node.js & npm

### Langkah Setup

```bash
# 1. Clone repository
git clone https://github.com/<username>/tukang-aja-website.git
cd tukang-aja-website

# 2. Install dependensi PHP
composer install

# 3. Salin dan konfigurasi .env
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi (opsional, belum ada database aktif)
php artisan migrate

# 5. Jalankan server
php artisan serve
```

Buka `http://localhost:8000` di browser.

---

## Logo

Logo disimpan di `public/images/logo.JPEG`.  
Untuk mengganti logo, cukup timpa file tersebut dengan gambar baru (format JPEG/PNG) — semua halaman otomatis ikut berubah.

---

## Struktur Halaman (Blade Views)

```
resources/views/
├── home.blade.php          ← Beranda
├── tentang-kami.blade.php  ← Tentang Kami
├── layanan.blade.php       ← Layanan
├── portofolio.blade.php    ← Portofolio
└── kontak.blade.php        ← Kontak
```

---

## Konfigurasi yang Perlu Diisi

Setelah clone, edit file `.env` atau langsung di `kontak.blade.php` untuk mengisi:

- Nomor WhatsApp: cari `628XXXXXXXXXX` → ganti dengan nomor asli
- Email: cari `kontak@tukangaja.com` → ganti jika berbeda
- URL Google Maps: cari `maps.google.com/?q=Kantor+TUKANG+AJA` → ganti dengan link lokasi asli
- Alamat & telepon di footer: cari `[Alamat Kantor - Placeholder]` dan `[08xx-xxxx-xxxx]`

---

## Lisensi

Hak cipta © 2025 TUKANG AJA. Seluruh hak dilindungi.
