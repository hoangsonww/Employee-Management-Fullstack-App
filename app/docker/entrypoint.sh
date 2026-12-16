#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

for key in APP_KEY APP_URL APP_TIMEZONE DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD REDIS_HOST; do
  eval val=\$$key
  if [ -n "$val" ]; then
    if grep -q "^${key}=" .env 2>/dev/null; then
      sed -i "s|^${key}=.*|${key}=${val}|" .env
    else
      echo "${key}=${val}" >> .env
    fi
  fi
done

php artisan key:generate --force --no-interaction 2>/dev/null || true
php artisan config:clear --no-interaction 2>/dev/null || true

echo "Waiting for MySQL..."
until php -r "
  try {
    new PDO(
      sprintf('mysql:host=%s;port=%s;dbname=%s', getenv('DB_HOST') ?: 'mysql', getenv('DB_PORT') ?: '3306', getenv('DB_DATABASE') ?: 'hr_dev'),
      getenv('DB_USERNAME') ?: 'hr_user',
      getenv('DB_PASSWORD') ?: 'hr_password'
    );
    exit(0);
  } catch (Throwable \$e) {
    exit(1);
  }
"; do
  sleep 2
done

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache public/user-uploads
chown -R www-data:www-data storage bootstrap/cache public/user-uploads 2>/dev/null || true
chmod -R 775 storage bootstrap/cache public/user-uploads 2>/dev/null || true

echo "Starting PHP-FPM..."
exec php-fpm