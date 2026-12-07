# Panduan Hosting & Deployment — BSW GENERATOR

Panduan ini berisi langkah-langkah untuk men-deploy aplikasi **BSW GENERATOR** secara **gratis di Render.com** (via Docker dari GitHub) maupun ke **VPS / Shared Hosting**.

---

## Opsi A: Hosting Gratis di Render.com (Direkomendasikan untuk Demo/Gratis)

Repository ini sudah dilengkapi `Dockerfile`, `.dockerignore`, dan `docker/start.sh` sehingga siap langsung dijalankan di Render.

### Langkah 1 — Buat Database Gratis di Render
1. Login ke [https://dashboard.render.com](https://dashboard.render.com) (bisa masuk pakai akun GitHub).
2. Klik **New +** → **PostgreSQL**.
3. Isi Name (misal `bsw-generator-db`), pilih Region terdekat (**Singapore**), lalu pilih Plan **Free** → klik **Create Database**.
4. Setelah aktif, salin **Internal Database URL** (format `postgresql://...`) untuk dipakai di Langkah 3.

### Langkah 2 — Buat Web Service dari GitHub
1. Klik **New +** → **Web Service**.
2. Hubungkan repository GitHub **`Farhanrolastgaming/BSW-GENERATOR`** (branch `main`).
3. Pada bagian konfigurasi:
   - **Language / Runtime**: pilih **Docker** (otomatis membaca `Dockerfile`).
   - **Region**: samakan dengan database (**Singapore**).
   - **Instance Type**: pilih **Free**.

### Langkah 3 — Isi Environment Variables di Render
Di bagian **Environment Variables**, tambahkan variabel berikut:
```env
APP_NAME=BSW Generator
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:ISI_DARI_FILE_ENV_LOKAL_ANDA
APP_URL=https://NAMA-SERVICE-ANDA.onrender.com

DB_CONNECTION=pgsql
DB_URL=TEMPEL_INTERNAL_DATABASE_URL_DARI_LANGKAH_1

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

GEMINI_API_KEY=ISI_GEMINI_API_KEY_ANDA
GOOGLE_BLOGGER_CLIENT_ID=ISI_CLIENT_ID_ANDA
GOOGLE_BLOGGER_CLIENT_SECRET=ISI_CLIENT_SECRET_ANDA
GOOGLE_BLOGGER_REDIRECT_URI=https://NAMA-SERVICE-ANDA.onrender.com/blogger/callback
```
> **Tips `APP_KEY`**: Anda bisa langsung menyalin nilai `APP_KEY=base64:...` dari file `.env` lokal Anda, atau generate baru dengan `php artisan key:generate --show`.

### Langkah 4 — Deploy & Uji Coba
1. Klik **Deploy Web Service** dan tunggu proses build Docker selesai (~3–5 menit).
2. Saat container menyala pertama kali, `docker/start.sh` otomatis menjalankan `storage:link`, `migrate --force`, dan `RoleAndUserSeeder` (membuat role `admin` & `user` serta akun admin awal `admin@genautopress.com` / password `password` — segera ganti password setelah login!).
3. Buka URL `https://NAMA-SERVICE-ANDA.onrender.com`, lalu tambahkan `https://NAMA-SERVICE-ANDA.onrender.com/blogger/callback` ke **Authorized redirect URIs** di Google Cloud Console.

---

## Opsi B: VPS / Dedicated Server (Nginx / Apache / aaPanel)

---

## 1. Kebutuhan Server
- **PHP**: 8.2 atau lebih baru (ekstensi: `curl`, `dom`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `xml`, `zip`)
- **Database**: MySQL 8.0+ atau MariaDB 10.6+
- **Composer**: v2+
- **Node.js & NPM**: v20+ (untuk build aset Vite; jika shared hosting tidak punya Node.js, build secara lokal lalu unggah folder `public/build`)
- **Web Server Document Root**: Arahkan ke folder **`/public`** (bukan root project)

---

## 2. Langkah Instalasi di Server

### A. Clone Repository & Install Dependencies
```bash
git clone https://github.com/Farhanrolastgaming/BSW-GENERATOR.git
cd BSW-GENERATOR

composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

### B. Konfigurasi `.env` Produksi
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan nilai berikut di file `.env`:
```env
APP_NAME="BSW Generator"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=user_database_anda
DB_PASSWORD=password_database_anda

# Jika shared hosting tidak menjalankan worker `queue:work`, gunakan `sync`
QUEUE_CONNECTION=sync

# AI & Integrasi
GEMINI_API_KEY=isi_api_key_gemini
GOOGLE_BLOGGER_CLIENT_ID=isi_client_id
GOOGLE_BLOGGER_CLIENT_SECRET=isi_client_secret
GOOGLE_BLOGGER_REDIRECT_URI="${APP_URL}/blogger/callback"
```

### C. Migrasi Database, Seeder Awal, & Storage Link
```bash
php artisan migrate --force
php artisan db:seed --class=RoleAndUserSeeder --force
php artisan storage:link
```
> **Catatan**: `RoleAndUserSeeder` hanya perlu dijalankan sekali saat database masih kosong untuk membuat role (`admin`, `user`) dan akun awal.

### D. Optimasi & Permission Folder
```bash
php artisan optimize
chmod -R 775 storage bootstrap/cache
```

---

## 3. Pengaturan Tambahan yang Wajib Dicek

1. **Google Cloud Console (Blogger OAuth)**:
   - Tambahkan URL callback produksi di *Authorized redirect URIs*:
     `https://domain-anda.com/blogger/callback`
   - Pastikan URL di `.env` (`APP_URL` dan `GOOGLE_BLOGGER_REDIRECT_URI`) memakai `https://` tanpa trailing slash.

2. **HTTPS & Reverse Proxy (Cloudflare / Nginx)**:
   - Aplikasi sudah dikonfigurasi dengan `trustProxies(at: '*')` di `bootstrap/app.php` dan `URL::forceScheme('https')` di `AppServiceProvider.php` ketika `APP_ENV=production`.

3. **Queue Worker (Opsional untuk VPS)**:
   - Jika memakai `QUEUE_CONNECTION=database` di VPS, jalankan Supervisor untuk `php artisan queue:work --sleep=3 --tries=3`.
   - Jika memakai Shared Hosting tanpa Supervisor, set `QUEUE_CONNECTION=sync` di `.env`.

4. **Update Aplikasi di Masa Depan**:
   ```bash
   git pull origin main
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan optimize:clear && php artisan optimize
   ```
