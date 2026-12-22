#!/bin/sh
# Dijalankan setiap kali container Render menyala.
set -e
cd /var/www/html

# Render menentukan port lewat variabel PORT
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Disk Render tidak permanen: pulihkan foto bawaan ruangan setiap kali menyala
mkdir -p storage/app/public/ruangan
cp -n database/seeders/images/ruangan/* storage/app/public/ruangan/ 2>/dev/null || true
php artisan storage:link --force

php artisan migrate --force

# Database masih kosong (deploy pertama): isi data awal
JUMLAH_PERAN="$(php artisan tinker --execute 'echo \App\Models\Peran::count();' 2>/dev/null | tail -n 1 | tr -dc '0-9')"
if [ "${JUMLAH_PERAN:-0}" = "0" ]; then
    php artisan db:seed --force
    php artisan db:seed --class=SubunitOrganisasiSeeder --force
fi

php artisan optimize

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
