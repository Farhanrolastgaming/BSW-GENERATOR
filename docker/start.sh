#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure Laravel storage & cache directories exist and are writable
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app/public/featured_images bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Create storage symlink if missing
php artisan storage:link || true

# Run database migrations & initial role seeder if roles table is empty
if php artisan migrate --force; then
    php -r "
        require 'vendor/autoload.php';
        \$app = require 'bootstrap/app.php';
        \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        if (\Spatie\Permission\Models\Role::count() === 0) {
            \Artisan::call('db:seed', ['--class' => 'RoleAndUserSeeder', '--force' => true]);
        }
    " || true
fi

# Cache config, routes, and views for production
php artisan optimize || true

exec apache2-foreground
