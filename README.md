# LogiTrans — Company Profile & Shipment Tracking

Website company profile perusahaan logistik dengan fitur **Cek Resi** berbasis database. Dibangun sebagai demo project portfolio menggunakan **Laravel 13**, **Blade**, dan **Tailwind CSS v4**.

![Homepage LogiTrans](docs/screenshots/home.png)

## Fitur

- **Company Profile** — halaman Beranda, Tentang Kami, Layanan, dan Kontak dengan desain minimalis modern (gaya Vercel/Linear).
- **Cek Resi** — pencarian nomor resi real-time: ringkasan pengiriman (status, rute, penerima, estimasi) + timeline riwayat perjalanan paket dari database.
- **Form Kontak** — validasi server-side, tersimpan ke database (`contact_messages`), dan dibatasi rate limit 5 request/menit.
- **SEO Basic** — meta description, Open Graph image, `sitemap.xml`, `robots.txt`, favicon, apple-touch-icon.
- **Custom 404 Page** dan navigasi mobile responsif.
- **Feature Tests** — 12 test PHPUnit (36 assertion) mencakup halaman, tracking, form kontak, sitemap, dan 404.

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

## Catatan

- Seluruh konten (nama perusahaan, alamat, testimoni, harga, nomor resi) bersifat fiktif untuk keperluan demo.
- Pesan dari form kontak tersimpan di database; pengiriman email/notifikasi belum diaktifkan.
- `public/robots.txt` berisi URL sitemap `localhost` — ganti dengan domain produksi setelah deploy.
