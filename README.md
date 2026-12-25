# LogiTrans — Company Profile & Shipment Tracking

[![CI](https://github.com/rasya-Hmmz/website-logistik/actions/workflows/ci.yml/badge.svg)](https://github.com/rasya-Hmmz/website-logistik/actions/workflows/ci.yml)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777bb4)](composer.json)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-ff2d20)](composer.json)

Website company profile perusahaan logistik dengan fitur **Cek Resi** berbasis database. Dibangun sebagai demo project portfolio menggunakan **Laravel 13**, **Blade**, dan **Tailwind CSS v4**.

![Homepage LogiTrans](docs/screenshots/home.png)

## Fitur

- **Company Profile** — halaman Beranda, Tentang Kami, Layanan, dan Kontak dengan desain minimalis modern (gaya Vercel/Linear).
- **Cek Resi** — pencarian nomor resi real-time: ringkasan pengiriman (status, rute, penerima, estimasi) + timeline riwayat perjalanan paket dari database.
- **Form Kontak** — validasi server-side, tersimpan ke database (`contact_messages`), dan dibatasi rate limit 5 request/menit.
- **SEO Basic** — meta description, Open Graph image, `sitemap.xml`, `robots.txt`, favicon, apple-touch-icon.
- **Custom 404 Page** dan navigasi mobile responsif.
- **Tests** — 14 test PHPUnit (42 assertion): halaman, tracking, form kontak, sitemap, 404, plus unit test label status pengiriman.

## Tech Stack

| Layer | Teknologi |
| --- | --- |
| Backend | PHP 8.4, Laravel 13 |
| Templating | Blade |
| Styling | Tailwind CSS v4 (via `@tailwindcss/vite`) |
| Build | Vite 8 |
| Database | SQLite |
| Testing | PHPUnit 12 |

## Demo

Jalankan aplikasi lalu buka `http://127.0.0.1:8000`.

| Nomor Resi | Status |
| --- | --- |
| `LT-2026-0001` | Dalam Perjalanan (Jakarta → Surabaya) |
| `LT-2026-0002` | Terkirim (Bandung → Yogyakarta) |
| `LT-2026-0003` | Menunggu Penjemputan (Medan → Jakarta) |

![Halaman Cek Resi](docs/screenshots/tracking.png)

## Cara Menjalankan

Kebutuhan: PHP >= 8.3, Composer, Node.js + npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Testing

```bash
php artisan test
```

## Struktur Utama

```
app/Http/Controllers/
├── TrackingController.php     # pencarian resi
└── ContactController.php      # simpan pesan kontak

app/Models/
├── Shipment.php               # data kiriman
├── ShipmentEvent.php          # riwayat perjalanan
└── ContactMessage.php         # pesan kontak

database/
├── migrations/                # shipments, shipment_events, contact_messages
└── seeders/ShipmentSeeder.php # 3 contoh kiriman + 8 event

resources/views/
├── layouts/app.blade.php      # layout, nav, footer, meta/OG
├── home.blade.php
├── about.blade.php
├── services.blade.php
├── contact.blade.php
├── tracking.blade.php
├── errors/404.blade.php
└── sitemap.blade.php

routes/web.php                 # routes halaman, tracking, contact, sitemap
```

## Arsitektur

Alur singkat: pengunjung → web server (Nginx + PHP-FPM, `artisan serve` di lokal) → `routes/web.php` → Blade statis untuk 4 halaman profil, `TrackingController` (baca `shipments` + timeline event), dan `ContactController` (validasi → `contact_messages`, di-throttle 5/menit). Semua data ada di satu file SQLite; CSS/JS dibangun Vite ke `public/build`.

[![Diagram arsitektur LogiTrans](docs/architecture.svg)](docs/architecture.html)

Versi interaktif (zoom, panel detail per komponen, ekspor PNG/SVG): buka [`docs/architecture.html`](docs/architecture.html) di browser.

## Deploy

Panduan lengkap beserta checklist pasca-deploy: [`DEPLOY.md`](DEPLOY.md). Ringkasnya:

- **VPS** — Nginx + PHP-FPM, document root ke `public/`, `php artisan migrate --force --seed`, `npm run build`, `storage/` writable.
- **Docker** — `docker build -t logitrans .` lalu `docker run -p 8000:8000 -e APP_KEY=... logitrans` (SQLite perlu volume kalau mau data persist).
- **Shared hosting** — upload project di luar `public_html`, arahkan document root ke `public/`.

## Catatan

- Seluruh konten (nama perusahaan, alamat, testimoni, harga, nomor resi) bersifat fiktif untuk keperluan demo.
- Pesan dari form kontak tersimpan di database; pengiriman email/notifikasi belum diaktifkan.
- `public/robots.txt` berisi URL sitemap `localhost` — ganti dengan domain produksi setelah deploy.
