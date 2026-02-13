# Helpzen Helpdesk System

Sistem Informasi Helpdesk Berbasis Web menggunakan Laravel dengan fitur chat realtime switchable.

baca readme.md
Akun Demo :

username :
spv@helpzen.com
teknisi@helpzen.com
user@helpzen.com

pw : password

## Fitur Utama

- ✅ Authentication multi-role (Admin, Teknisi, User)
- ✅ Dashboard berbeda per role
- ✅ Sistem tiket lengkap dengan kategori, sub-kategori, prioritas
- ✅ SLA (Service Level Agreement) dengan escalation otomatis
- ✅ Chat realtime berbasis tiket (switchable Pusher/WebSockets)
- ✅ Notifikasi realtime
- ✅ Laporan & Export (Excel & PDF)
- ✅ Activity log & audit trail
- ✅ RBAC dengan Middleware & Policies

## Teknologi

- **Backend**: Laravel 11+
- **Database**: MySQL
- **Frontend**: Blade + Vite
- **Realtime**: Laravel Broadcasting (switchable Pusher/WebSockets)
- **UI**: Ubuntu-inspired dark theme dengan Poppins font

## Keamanan

Audit keamanan fundamental dan praktik yang diterapkan (autentikasi, otorisasi, CSRF, rate limiting, security headers, dll.) didokumentasikan di **[SECURITY.md](SECURITY.md)**.

## Panduan Deploy Lengkap

Untuk tutorial deploy dari awal (kebutuhan, ekstensi PHP, dan langkah lengkap) lihat **[DEPLOY.md](DEPLOY.md)**. Dokumen tersebut berisi 3 panduan:

- **Shared Hosting** – deploy di cPanel/shared hosting
- **Localhost dengan XAMPP** – jalankan dengan `php artisan serve`
- **VPS** – deploy di Ubuntu dengan Nginx, PHP-FPM, MySQL, Reverb (Supervisor)

## Instalasi

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpzen_helpdesk
DB_USERNAME=root
DB_PASSWORD=
```

5. Konfigurasi Broadcasting (Pusher atau Laravel WebSockets)

**Untuk Pusher Cloud:**
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=ap1
```

**Untuk Laravel WebSockets (localhost/VPS):**
```env
BROADCAST_DRIVER=pusher
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
PUSHER_APP_ID=local
PUSHER_APP_KEY=local
PUSHER_APP_SECRET=local
```

6. Run migrations & seeder
```bash
php artisan migrate
php artisan db:seed
```

7. Build assets
```bash
npm run build
# atau untuk development
npm run dev
```

8. Start server
```bash
php artisan serve
```

### Menguji Chat Realtime di Localhost

`.env` default memakai **Laravel Reverb** (cocok untuk Node 20/22 dan Windows). Agar chat realtime jalan:

1. **Jalankan Reverb** (terminal ke-1):
   ```bash
   php artisan reverb:start
   ```
   Reverb akan listen di `127.0.0.1:8080`. Tidak bergantung pada versi Node. Chat broadcast langsung (tidak perlu `queue:work` untuk chat).

   **Jika muncul "There are no commands defined in the reverb namespace":** jalankan dulu `composer dump-autoload` lalu `php artisan package:discover`, setelah itu coba lagi `php artisan reverb:start`.

2. **Jalankan Laravel** (terminal ke-2): `php artisan serve`

3. **Jalankan Vite** (terminal ke-3): `npm run dev`

4. **Uji chat:** Buka dua browser (atau satu normal + satu incognito). Login user berbeda (mis. User + Teknisi). Buka tiket yang sama di kedua browser. Kirim pesan di satu sisi — pesan harus muncul di sisi lain tanpa refresh.

**Alternatif Soketi** (hanya Node 14, 16, atau 18 — tidak support Node 20/22):
- Di `.env` set `BROADCAST_CONNECTION=pusher`, `PUSHER_PORT=6001`, `VITE_PUSHER_PORT=6001`.
- Jalankan: `npx @soketi/soketi start` (port 6001).

> **Catatan:** Soketi memakai uWebSockets.js yang hanya mendukung Node 14/16/18. Jika Anda pakai Node 20 atau 22 (mis. di Windows), gunakan **Laravel Reverb** seperti di atas. Untuk production bisa ganti ke Pusher Cloud dengan mengisi `PUSHER_*` dari [pusher.com](https://pusher.com).

### Email Notifikasi (Queue)

Notifikasi email (tiket baru, assign, status berubah, balasan chat) dikirim via **queue**. Agar email terkirim:

1. Konfigurasi mail di `.env` (mis. `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`).
2. Jalankan queue worker (terminal terpisah):
   ```bash
   php artisan queue:work
   ```

**Jika `php artisan queue:work` tidak berjalan atau error:**

- **Uji queue:** Jalankan `php artisan queue:test` — perintah ini mendispatch job uji lalu menjalankan `queue:work --once`. Jika berhasil, Anda akan melihat "Queue worker ran successfully".
- Pastikan di `.env`: `QUEUE_CONNECTION=database` (bukan `sync`). Jika `sync`, job jalan langsung tanpa queue.
- Pastikan `QUEUE_FAILED_DRIVER=database-uuids` (bukan `database-db`). Nilai `database-db` tidak valid di Laravel dan bisa membuat worker gagal.
- Pastikan migrasi sudah dijalankan: tabel `jobs` dan `failed_jobs` harus ada (`php artisan migrate`).
- Bersihkan config cache: `php artisan config:clear`, lalu coba lagi `php artisan queue:work`.
- Untuk melihat error: jalankan `php artisan queue:work -v` (verbose). Cek juga tabel `failed_jobs` jika job gagal.
- **Menjalankan worker:** `php artisan queue:work` akan berjalan terus dan memproses job. Saat tidak ada job, terminal tampak “diam” — itu normal. Untuk menghentikan: Ctrl+C.

### WhatsApp Notifikasi (Opsional)

Notifikasi WhatsApp (tiket baru, assign, status berubah, balasan chat) dikirim via **queue** ke nomor `phone` user. Opsional: aktifkan dengan `WHATSAPP_ENABLED=true` dan pilih driver.

**Driver Fonnte (gateway):**
```env
WHATSAPP_ENABLED=true
WHATSAPP_DRIVER=fonnte
WHATSAPP_FONNTE_URL=https://api.fonnte.com/send
WHATSAPP_FONNTE_TOKEN=your-token
```

**Driver Twilio (WhatsApp Business API):**
```env
WHATSAPP_ENABLED=true
WHATSAPP_DRIVER=twilio
WHATSAPP_TWILIO_SID=your-sid
WHATSAPP_TWILIO_TOKEN=your-token
WHATSAPP_TWILIO_FROM=whatsapp:+14155238886
```

Pastikan user memiliki nomor telepon (`phone`) di profil. Nomor dinormalisasi ke format 62xxx. Jalankan `php artisan queue:work` agar pesan terkirim.

**Bisa di localhost?** Ya. Aplikasi hanya mengirim HTTP request ke API Fonnte/Twilio; gateway yang mengirim WA. Tidak perlu domain publik atau ngrok.

### Template Notifikasi (Admin)

Template isi email dan WhatsApp bisa diedit dari menu **Template Notifikasi** (hanya Admin). Placeholder: `{{app_name}}`, `{{user_name}}`, `{{ticket_number}}`, `{{ticket_subject}}`, `{{message}}`, `{{url}}`. Setelah `php artisan migrate`, jalankan seeder template: `php artisan db:seed --class=NotificationTemplateSeeder` (atau `php artisan db:seed` jika fresh install).

### Preferensi Notifikasi

Setiap user (semua role) bisa mengatur channel notifikasi di menu **Preferensi Notifikasi**: in-app (lonceng), email, dan/atau WhatsApp. Pilihan disimpan per user; pengiriman notifikasi (tiket baru, assign, status, chat) mematuhi preferensi tersebut. Default: ketiga channel aktif.

### SLA per Kategori/Prioritas (Admin)

Admin mengatur SLA dari menu **SLA per Kategori/Prioritas**: tambah/edit rule dengan **kategori** (opsional), **prioritas** (opsional), **response time** (jam), **resolution time** (jam). Saat user membuat tiket, SLA dipilih otomatis: rule paling spesifik (kategori + prioritas) > kategori saja > prioritas saja > default (tanpa kategori & prioritas). Form buat tiket tidak lagi memilih SLA manual.

### Reminder SLA (Cron + Queue)

Reminder dikirim sebelum **response due** dan **resolution due** (default: 2 jam sebelum). Konfigurasi: `SLA_REMINDER_HOURS_BEFORE=2` di `.env`. Command `sla:remind` dijadwalkan setiap 30 menit; job dikirim ke queue (in-app + email + WhatsApp sesuai preferensi user, ke teknisi assignee & admin).

**Agar reminder jalan:**
1. Jalankan scheduler: `php artisan schedule:work` (atau cron: `* * * * * php path/to/artisan schedule:run`).
2. Jalankan queue worker: `php artisan queue:work`.

### Export jadwal (laporan harian/mingguan ke email)

Laporan tiket (Excel atau PDF) dapat dikirim otomatis ke email penerima:
- **Harian:** tiket kemarin, dikirim setiap hari jam 07:00.
- **Mingguan:** tiket 7 hari terakhir, dikirim pada hari yang dikonfigurasi (default: Senin) jam 07:00.

Konfigurasi di `.env`:
- `SCHEDULED_REPORT_ENABLED=true` — aktifkan fitur.
- `SCHEDULED_REPORT_DAILY=true` / `SCHEDULED_REPORT_WEEKLY=true` — aktifkan harian/mingguan.
- `SCHEDULED_REPORT_WEEKLY_DAY=1` — 1 = Senin, 7 = Minggu.
- `SCHEDULED_REPORT_FORMAT=excel` atau `pdf`.
- `SCHEDULED_REPORT_RECIPIENTS=admins` — kirim ke semua admin, atau isi email dipisah koma: `admin@example.com,other@example.com`.

**Agar jalan:** pastikan MAIL_* dikonfigurasi dan jalankan scheduler + queue worker (sama seperti reminder SLA). Manual: `php artisan report:send-scheduled` (harian + mingguan jika hari ini hari mingguan), atau `php artisan report:send-scheduled --daily` / `--weekly`.

## Default Login

- **Admin**: admin@helpzen.com / password
- **Teknisi**: teknisi@helpzen.com / password
- **User**: user@helpzen.com / password

## Scheduled Commands

Di `routes/console.php` sudah dijadwalkan:
- **sla:remind** — setiap 30 menit (reminder SLA sebelum due, job ke queue).
- **report:send-scheduled** — setiap hari jam 07:00 (laporan harian + mingguan jika hari ini hari mingguan; butuh `SCHEDULED_REPORT_ENABLED=true`).

Tambahkan jika perlu (mis. di `routes/console.php`):
```php
// Check SLA overdue setiap jam
Schedule::command('tickets:check-sla')->hourly();

// Escalate overdue tickets setiap 6 jam
Schedule::command('tickets:escalate')->everySixHours();
```
