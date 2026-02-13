# Panduan Deploy Helpzen Helpdesk

Dokumen ini berisi **3 tutorial lengkap** deploy aplikasi Helpzen Helpdesk agar berjalan normal:

1. [Shared Hosting](#1-shared-hosting)
2. [Localhost dengan XAMPP (metode php artisan serve)](#2-localhost-dengan-xampp-metode-php-artisan-serve)
3. [VPS](#3-vps)

---

## Kebutuhan Umum Aplikasi

### Versi yang Didukung

| Komponen   | Versi Minimal |
|-----------|----------------|
| PHP       | **8.2** atau lebih baru |
| Composer  | **2.x** |
| MySQL     | **5.7** / **8.0** atau MariaDB 10.3+ |
| Node.js   | **18.x** atau **20.x** (untuk build asset & opsional Reverb) |
| npm       | **9.x** atau lebih baru |

### Ekstensi PHP yang Harus Aktif

Pastikan ekstensi berikut **enabled** di `php.ini`:

| Ekstensi   | Kegunaan |
|------------|-----------|
| **bcmath** | Perhitungan presisi tinggi (hashing, enkripsi) |
| **ctype**  | Validasi karakter |
| **curl**   | HTTP request (notifikasi, webhook) |
| **dom**    | XML/HTML (DOM PDF, Excel) |
| **fileinfo** | Deteksi tipe file (upload) |
| **json**   | Encode/decode JSON |
| **mbstring** | String multibyte (UTF-8) |
| **openssl** | Enkripsi, HTTPS |
| **pdo**    | Koneksi database |
| **pdo_mysql** | Driver MySQL |
| **tokenizer** | Parser PHP |
| **xml**    | XML (Excel, PDF) |
| **gd** atau **imagick** | Olah gambar (avatar, logo) |

Cek ekstensi yang aktif:
```bash
php -m
```

### Kebutuhan Lainnya

- **Storage:** folder `storage/` dan `bootstrap/cache/` harus **writable** (chmod 775 atau 777).
- **Symlink:** `php artisan storage:link` untuk akses file upload (avatar, logo, lampiran) via URL.
- **Session/Cache/Queue:** Aplikasi memakai **database** untuk session, cache, dan queue (tabel dibuat saat migrate).

---

# 1. Shared Hosting

Deploy Helpzen di shared hosting (cPanel, DirectAdmin, dll). Biasanya **tidak** ada akses SSH atau command line; upload file dan atur via panel.

## 1.1 Kebutuhan Shared Hosting

- PHP **8.2+** (pilih di MultiPHP atau PHP Selector).
- MySQL database (buat database + user lewat cPanel).
- Akses **File Manager** atau FTP.
- Opsional: Cron job untuk queue worker (jika fitur email/notifikasi diaktifkan).

## 1.2 Aktifkan Ekstensi PHP

Di cPanel / PHP Selector / Select PHP Version:

- Aktifkan: **bcmath**, **ctype**, **curl**, **dom**, **fileinfo**, **json**, **mbstring**, **openssl**, **pdo**, **pdo_mysql**, **tokenizer**, **xml**, **gd** (atau imagick).
- Pastikan **disable_functions** tidak memblokir: `exec`, `shell_exec`, `symlink` (jika perlu `storage:link`). Jika symlink diblokir, Anda bisa manual copy isi `storage/app/public` ke `public/storage`.

## 1.3 Persiapan di Komputer Lokal

1. **Clone dan install dependency** (di PC Anda):
   ```bash
   git clone <repository-url> Helpzen
   cd Helpzen
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```
   #ini tidak perlu jika file sudah di download#

2. **Copy `.env.example` jadi `.env`**, lalu isi:
   ```env
   APP_NAME="Helpzen Helpdesk"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com
   APP_TIMEZONE=Asia/Jakarta
   APP_VERSION=1.0

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=user_database
   DB_PASSWORD=password_database

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database

   BROADCAST_CONNECTION=log
   ```
   Di shared hosting, **broadcasting** biasanya diset `log` (chat realtime tidak jalan) atau pakai **Pusher Cloud** (isi `PUSHER_*` dari pusher.com).

3. **Generate key**:
   ```bash
   php artisan key:generate
   ```
   Copy nilai `APP_KEY` dari `.env` (untuk nanti paste di hosting).

## 1.4 Upload ke Hosting

1. Upload **seluruh isi folder** Helpzen (kecuali `node_modules`, `.git`) ke **document root** domain (biasanya `public_html`) atau ke subfolder, misalnya `public_html/helpzen`.

2. **Pindahkan isi `public/` ke root web:**
   - Jika aplikasi di `public_html/helpzen`, maka isi folder **`public/`** (index.php, .htaccess, dll) harus diakses dari URL. Ada dua cara:
     - **Cara A:** Root web = folder `helpzen/public` (atur di cPanel “Document Root” ke `.../helpzen/public`).
     - **Cara B:** Copy isi `public/` ke `public_html/`, lalu edit `public_html/index.php`: ubah `__DIR__.'/../vendor/autoload.php'` menjadi `__DIR__.'/vendor/autoload.php'` dan `__DIR__.'/../bootstrap/app.php'` menjadi `__DIR__.'/bootstrap/app.php'` (sesuaikan path jika struktur folder berbeda). **Tidak disarankan** jika Anda tidak paham path; lebih aman pakai Cara A.

3. Upload **`.env`** (buat manual di hosting jika tidak bisa upload file dot). Paste isi .env dari lokal; pastikan `APP_KEY` dan `DB_*` sudah benar.

## 1.5 Atur Permission & Storage Link

- Via **File Manager**: klik kanan folder `storage` dan `bootstrap/cache` → Change Permissions → **775** (atau 777 jika 775 error).
- Jika ada **SSH**:
  ```bash
  cd /path/ke/helpzen
  chmod -R 775 storage bootstrap/cache
  php artisan storage:link
  ```
- Jika tidak ada SSH dan symlink diblokir: buat folder `public/storage` lalu isi dengan copy dari `storage/app/public` (avatar, logo, lampiran akan tersimpan di sana).

## 1.6 Import Database & Migrasi

- Buat database + user di cPanel → MySQL.
- Import **SQL** dari lokal (export dulu dari MySQL Anda setelah `php artisan migrate` dan seed) atau:
  - Jika hosting menyediakan **PHP** dan bisa jalankan satu kali script: buat file `migrate.php` isi `<?php require 'vendor/autoload.php'; $app = require_once 'bootstrap/app.php'; $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap(); passthru('php artisan migrate --force');` lalu akses lewat browser sekali, setelah itu hapus file tersebut.

Alternatif paling aman: jalankan migrasi di **lokal** dengan koneksi DB hosting (ubah sementara `DB_HOST` ke host MySQL dari cPanel), lalu export database dan import lewat phpMyAdmin di hosting.

## 1.7 Verifikasi

- Buka `https://domain-anda.com` (atau path yang Anda pilih).
- Halaman login harus muncul; coba login.
- Cek halaman Profil → upload avatar; cek Logo di Pengaturan; cek chat (jika BROADCAST_CONNECTION=log, chat tidak realtime).

## 1.8 Cron (Opsional)

Jika pakai fitur queue (email, laporan terjadwal), di cPanel tambah Cron Job:

```text
* * * * * cd /path/ke/helpzen && php artisan schedule:run >> /dev/null 2>&1
```

Ganti `/path/ke/helpzen` dengan path absolut ke folder aplikasi di hosting.

---

# 2. Localhost dengan XAMPP (metode php artisan serve)

Menjalankan Helpzen di Windows dengan XAMPP dan **php artisan serve** (tanpa perlu atur Virtual Host).

## 2.1 Kebutuhan

- **XAMPP** dengan PHP **8.2** atau lebih baru (ambil dari [Apache Friends](https://www.apachefriends.org/) atau pakai XAMPP 8.2+).
- **Composer** ([getcomposer.org](https://getcomposer.org/)).
- **Node.js 18** atau **20** + **npm** ([nodejs.org](https://nodejs.org/)).
- **Git** (opsional, untuk clone).

## 2.2 Install XAMPP & Aktifkan Ekstensi PHP

1. Install XAMPP (pilih PHP 8.2+).
2. Buka **`C:\xampp\php\php.ini`** (atau path XAMPP Anda).
3. Pastikan ekstensi berikut **tidak di-comment** (hapus `;` di depan):
   ```ini
   extension=bcmath
   extension=curl
   extension=dom
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=tokenizer
   extension=xml
   ```
   Simpan lalu restart Apache (jika dipakai) dari XAMPP Control Panel.

## 2.3 Path PHP & Composer di CMD

Pastikan **PHP** dan **Composer** bisa dipanggil dari CMD:

- Tambahkan ke PATH Windows:
  - `C:\xampp\php`
  - Path folder Composer (misalnya `C:\ProgramData\ComposerSetup\bin`).
- Buka CMD baru, cek:
  ```cmd
  php -v
  composer -V
  ```

## 2.4 Database MySQL di XAMPP

1. Jalankan **MySQL** dari XAMPP Control Panel.
2. Buka **phpMyAdmin** (http://localhost/phpmyadmin).
3. Buat database, misalnya: **`helpzen`** (collation: utf8mb4_unicode_ci).
4. (Opsional) Buat user khusus atau pakai `root` dengan password kosong untuk development.

## 2.5 Clone & Install Aplikasi

1. Buka CMD/PowerShell, masuk ke folder yang diinginkan (misalnya `C:\xampp\htdocs` atau `C:\Projects`):
   ```cmd
   cd C:\xampp\htdocs
   git clone <repository-url> Helpzen
   cd Helpzen
   ```
   Jika tidak pakai Git, extract ZIP proyek ke folder tersebut lalu `cd Helpzen`.

2. **Install dependency PHP:**
   ```cmd
   composer install
   ```

3. **Copy environment:**
   ```cmd
   copy .env.example .env
   php artisan key:generate
   ```

4. **Atur `.env`** (database & URL):
   ```env
   APP_NAME="Helpzen Helpdesk"
   APP_URL=http://127.0.0.1:8000
   APP_DEBUG=true

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=helpzen
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrasi & seed:**
   ```cmd
   php artisan migrate
   php artisan db:seed
   ```

6. **Install dependency Node & build asset:**
   ```cmd
   npm install
   npm run build
   ```

7. **Storage link:**
   ```cmd
   php artisan storage:link
   ```

## 2.6 Menjalankan Aplikasi (php artisan serve)

1. **Terminal 1 – Laravel:**
   ```cmd
   cd C:\xampp\htdocs\Helpzen
   php artisan serve
   ```
   Aplikasi berjalan di **http://127.0.0.1:8000**.

2. **(Opsional) Chat realtime – Reverb (Terminal 2):**
   ```cmd
   cd C:\xampp\htdocs\Helpzen
   php artisan reverb:start
   ```
   Pastikan di `.env`: `BROADCAST_CONNECTION=reverb`, `REVERB_PORT=8080`, dan `VITE_PUSHER_PORT=8080`.

3. **(Opsional) Development asset live – Vite (Terminal 3):**
   ```cmd
   npm run dev
   ```
   Jika hanya pakai `npm run build`, langkah ini tidak wajib.

## 2.7 Akses Aplikasi

- Buka browser: **http://127.0.0.1:8000**.
- Login dengan user dari seeder (biasanya ada Admin, Teknisi, User; cek `database/seeders/`).

## 2.8 Troubleshooting Localhost

| Masalah | Solusi |
|--------|--------|
| `php.ini` tidak ketemu | Jalankan `php --ini` di CMD untuk lokasi file yang dipakai. |
| Ekstensi tidak loaded | Edit `php.ini` yang dipakai `php`, restart CMD. |
| Port 8000 sudah dipakai | Jalankan: `php artisan serve --port=8001`. |
| Reverb "no commands" | Jalankan: `composer dump-autoload`, `php artisan package:discover`, lalu `php artisan reverb:start` lagi. |

---

# 3. VPS

Deploy Helpzen di VPS (Ubuntu 22.04 atau 24.04) dengan Nginx, PHP-FPM, MySQL, dan opsional Reverb + Supervisor.

## 3.1 Kebutuhan VPS

- OS: **Ubuntu 22.04 LTS** atau **24.04 LTS**.
- Minimal: 1 CPU, 1 GB RAM (2 GB lebih nyaman).
- Akses **root** atau user dengan sudo.

## 3.2 Install Paket Dasar

```bash
sudo apt update
sudo apt install -y software-properties-common curl unzip git
```

## 3.3 Install PHP 8.2+ dan Ekstensi

```bash
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2-fpm php8.2-cli php8.2-mysql php8.2-xml php8.2-mbstring \
  php8.2-curl php8.2-zip php8.2-bcmath php8.2-dom php8.2-gd php8.2-intl php8.2-opcache
```

Cek:
```bash
php -v
php -m
```

Pastikan ada: bcmath, curl, dom, fileinfo, gd, json, mbstring, openssl, pdo, pdo_mysql, tokenizer, xml.

## 3.4 Install Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V
```

## 3.5 Install Node.js 20 (untuk build asset & opsional Reverb)

```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
node -v
npm -v
```

## 3.6 Install MySQL

```bash
sudo apt install -y mysql-server
sudo mysql_secure_installation
```

Buat database dan user:

```bash
sudo mysql -e "CREATE DATABASE helpzen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER 'helpzen'@'localhost' IDENTIFIED BY 'ganti_password_kuat';"
sudo mysql -e "GRANT ALL ON helpzen.* TO 'helpzen'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
```

## 3.7 Clone Aplikasi & Install

```bash
cd /var/www
sudo git clone <repository-url> helpzen
sudo chown -R www-data:www-data /var/www/helpzen
cd /var/www/helpzen
```

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```env
APP_NAME="Helpzen Helpdesk"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=helpzen
DB_USERNAME=helpzen
DB_PASSWORD=ganti_password_kuat

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Reverb (untuk chat realtime di VPS)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=local
REVERB_APP_KEY=local
REVERB_APP_SECRET=local
REVERB_HOST=0.0.0.0
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_PUSHER_APP_KEY=local
VITE_PUSHER_HOST=domain-anda.com
VITE_PUSHER_PORT=8080
VITE_PUSHER_SCHEME=https
```

Lalu:

```bash
php artisan migrate --force
php artisan db:seed --force
npm ci
npm run build
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data /var/www/helpzen/storage /var/www/helpzen/bootstrap/cache
sudo chmod -R 775 /var/www/helpzen/storage /var/www/helpzen/bootstrap/cache
```

## 3.8 Install & Konfigurasi Nginx

```bash
sudo apt install -y nginx
```

Buat config site (ganti `domain-anda.com`):

```bash
sudo nano /etc/nginx/sites-available/helpzen
```

Isi:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name domain-anda.com;
    root /var/www/helpzen/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
        fastcgi_read_timeout 300;
    }
}
```

Aktifkan dan reload:

```bash
sudo ln -s /etc/nginx/sites-available/helpzen /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

(Opsional) HTTPS dengan Certbot:

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-anda.com
```

## 3.9 Reverb (Chat Realtime) dengan Supervisor

Agar Reverb jalan terus dan auto-restart:

```bash
sudo apt install -y supervisor
sudo nano /etc/supervisor/conf.d/helpzen-reverb.conf
```

Isi:

```ini
[program:helpzen-reverb]
process_name=%(program_name)s
command=php /var/www/helpzen/artisan reverb:start
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/helpzen/storage/logs/reverb.log
stopwaitsecs=3600
```

Lalu:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start helpzen-reverb
sudo supervisorctl status
```

Pastikan firewall mengizinkan port **8080** (untuk WebSocket):

```bash
sudo ufw allow 8080/tcp
sudo ufw reload
```

Di Nginx, tambahkan reverse proxy untuk WebSocket (di dalam `server { ... }` yang sama atau server block HTTPS):

```nginx
location /app/ {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "Upgrade";
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
}
```

Lalu di `.env` pastikan:

```env
VITE_PUSHER_HOST=domain-anda.com
VITE_PUSHER_PORT=443
VITE_PUSHER_SCHEME=https
```

Dan di `config/reverb.php` / broadcasting, pastikan host/port konsisten dengan Nginx.

## 3.10 Queue Worker (Opsional – Email & Job)

Jika memakai queue (email, laporan terjadwal):

```bash
sudo nano /etc/supervisor/conf.d/helpzen-worker.conf
```

Isi:

```ini
[program:helpzen-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/helpzen/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/helpzen/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start helpzen-worker
```

## 3.11 Cron untuk Scheduler

```bash
sudo crontab -u www-data -e
```

Tambahkan:

```cron
* * * * * cd /var/www/helpzen && php artisan schedule:run >> /dev/null 2>&1
```

## 3.12 Verifikasi

- Buka https://domain-anda.com → halaman login.
- Login, cek dashboard, profil, upload avatar, logo, buat tiket, chat (jika Reverb dan Nginx WebSocket sudah benar).

---

## Ringkasan Cek List

| Item | Shared Hosting | XAMPP (localhost) | VPS |
|------|----------------|-------------------|-----|
| PHP 8.2+ | ✅ Pilih di panel | ✅ php.ini | ✅ apt install |
| Ekstensi PHP | ✅ PHP Selector | ✅ php.ini | ✅ apt install |
| MySQL | ✅ cPanel MySQL | ✅ XAMPP MySQL | ✅ mysql-server |
| Composer | ✅ Di lokal, upload | ✅ Global | ✅ Global |
| npm run build | ✅ Di lokal, upload | ✅ Wajib | ✅ Wajib |
| .env & APP_KEY | ✅ Upload / paste | ✅ copy + generate | ✅ generate |
| storage writable | ✅ chmod 775 | ✅ Biasanya OK | ✅ chown www-data |
| storage:link | ✅ SSH atau manual | ✅ php artisan | ✅ php artisan |
| Realtime (Reverb) | ❌ Biasanya log | ✅ reverb:start | ✅ Supervisor |
| Web server | Hosting | php artisan serve | Nginx |

Dengan mengikuti salah satu dari tiga tutorial di atas, aplikasi Helpzen Helpdesk dapat berjalan normal sesuai lingkungan Anda.
