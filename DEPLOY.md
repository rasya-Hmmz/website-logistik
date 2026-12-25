# Deploy LogiTrans

Aplikasi ini satu container/satu server sederhana: **PHP 8.4 + Laravel 13 + SQLite**, tanpa queue worker, tanpa Redis, tanpa cron. Artinya cukup tiga hal saat deploy: environment produksi, aset hasil `npm run build`, dan file SQLite yang writable.

- Template env: [`.env.production.example`](.env.production.example)
- Image Docker: [`Dockerfile`](Dockerfile) + [`docker/start.sh`](docker/start.sh)
- CI (test + build tiap push): [`.github/workflows/ci.yml`](.github/workflows/ci.yml)

## Checklist wajib sebelum online

```bash
cp .env.production.example .env
php artisan key:generate          # isi APP_KEY
# APP_ENV=production, APP_DEBUG=false, APP_URL=https://domain-anda.com
touch database/database.sqlite
php artisan migrate --force --seed
npm ci && npm run build
```

1. `APP_DEBUG=false` — halaman error Laravel membocorkan isi `.env` kalau dibiarkan `true`.
2. `storage/` dan `bootstrap/cache/` harus writable oleh user PHP (`chmod -R 775`, owner `www-data`).
3. `public/robots.txt` masih menunjuk sitemap `localhost` — ganti ke URL produksi.
4. Root web server **harus** `public/`, bukan folder project. Kalau tidak, `.env` bisa diunduh dari browser.
5. SQLite butuh satu file yang persist: kalau platform memakai filesystem ephemeral, pesan kontak hilang tiap redeploy.

## Opsi A — VPS (Nginx + PHP-FPM)

Paling pas untuk demo portfolio dengan domain sendiri.

```bash
# Ubuntu 24.04
sudo apt install nginx php8.4-fpm php8.4-sqlite3 php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip unzip git nodejs npm
sudo mkdir -p /var/www/logitrans && sudo chown -R $USER:www-data /var/www/logitrans
git clone https://github.com/rasya-Hmmz/website-logistik.git /var/www/logitrans
cd /var/www/logitrans
cp .env.production.example .env && php artisan key:generate
touch database/database.sqlite
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed
npm ci && npm run build
sudo chown -R www-data:www-data storage bootstrap/cache database
```

Nginx site:

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/logitrans/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
```

Lalu `sudo ln -s /etc/nginx/sites-available/logitrans /etc/nginx/sites-enabled/ && sudo nginx -t && sudo systemctl reload nginx`, dan pasang TLS: `sudo certbot --nginx -d domain-anda.com`.

Upaya update berikutnya: `git pull && composer install --no-dev && php artisan migrate --force && npm ci && npm run build && php artisan optimize:clear`.

## Opsi B — Docker (Render / Railway / Fly.io / VPS)

```bash
docker build -t logitrans .
docker run -p 8000:8000 \
  -e APP_KEY="$(php artisan key:generate --show)" \
  -e APP_URL=http://localhost:8000 \
  logitrans
```

Container menjalankan `php artisan migrate` saat start, meng-seed contoh kiriman hanya jika tabel `shipments` masih kosong, lalu `php artisan serve` di port `$PORT` (default 8000).

Catatan penting:

- Image ini **demo-grade**: memakai PHP built-in server, bukan Nginx + PHP-FPM. Beban rendah dan portfolio aman, trafik nyata lebih baik pakai Opsi A.
- SQLite ada di dalam container. Untuk data yang persist, mount volume ke `/var/www/html/database` (Render Disk, Fly volume, atau `-v logitrans-db:/var/www/html/database`).
- Variabel yang wajib di-set di platform: `APP_KEY`, `APP_URL`. `PORT` biasanya otomatis dari platform.
- Dockerfile ini belum diuji di mesin developer (tidak ada Docker daemon lokal) — build pertama di platform adalah verifikasinya.

## Opsi C — Shared hosting (cPanel)

1. Upload project **di luar** `public_html`, misal `~/logitrans`.
2. Arahkan document root domain ke `~/logitrans/public` (atau copy isi `public/` ke `public_html` dan sesuaikan path `index.php`).
3. Jalankan `composer install --no-dev`, `npm ci && npm run build` lewat SSH/Terminal, atau upload folder `vendor/` dan `public/build/` dari lokal.
4. Set `.env` produksi, `php artisan key:generate`, `touch database/database.sqlite`, `php artisan migrate --force --seed`.
5. Pastikan `storage/` dan `bootstrap/cache/` writable (755/775).

## Setelah live

- [ ] `https://domain-anda.com` 200, tombol nav semua halaman jalan
- [ ] `https://domain-anda.com/tracking?resi=LT-2026-0001` menampilkan timeline
- [ ] Resi ngawur (`/tracking?resi=XXX`) menampilkan pesan "tidak ditemukan"
- [ ] Form kontak tersimpan (cek `php artisan tinker` → `ContactMessage::latest()->first()`)
- [ ] Submit ke-6 dalam semenit kena rate limit (HTTP 429)
- [ ] `/sitemap.xml` dan `/robots.txt` memakai domain produksi
- [ ] `APP_DEBUG=false`: buka URL ngawur, tidak ada stack trace
