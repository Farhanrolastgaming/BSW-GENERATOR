# Panduan Hosting & Deployment — BSW GENERATOR

Panduan ini berisi langkah-langkah untuk men-deploy aplikasi **BSW GENERATOR** ke server produksi (VPS Linux, aaPanel, Nginx/Apache, maupun Shared Hosting / cPanel).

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
