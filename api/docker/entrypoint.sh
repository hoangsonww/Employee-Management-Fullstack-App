#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

sync_env_key() {
  key=$1
  eval val=\$$key
  if [ -n "$val" ]; then
    if grep -q "^${key}=" .env; then
      sed -i "s|^${key}=.*|${key}=${val}|" .env
    else
      echo "${key}=${val}" >> .env
    fi
  fi
}

for key in APP_KEY APP_URL APP_TIMEZONE DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD; do
  sync_env_key "$key"
done

php artisan key:generate --force --no-interaction 2>/dev/null || true
php artisan config:clear --no-interaction 2>/dev/null || true

try_db() {
  host=$1
  php -r "
    try {
      new PDO(
        sprintf('pgsql:host=%s;port=%s;dbname=%s', '$host', getenv('DB_PORT') ?: '5432', getenv('DB_DATABASE') ?: 'hr_app'),
        getenv('DB_USERNAME') ?: 'hrapp',
        getenv('DB_PASSWORD') ?: 'password',
        [PDO::ATTR_TIMEOUT => 3]
      );
      exit(0);
    } catch (Throwable \$e) {
      exit(1);
    }
  "
}

echo "Waiting for Postgres (service name: postgres)..."
DB_HOST="${DB_HOST:-postgres}"
tries=0
until try_db "$DB_HOST"; do
  tries=$((tries + 1))
  if [ "$tries" -ge 15 ] && [ "$DB_HOST" = "postgres" ]; then
    echo "Service name postgres unreachable; trying host.docker.internal via published port..."
    DB_HOST=host.docker.internal
    export DB_HOST
    sync_env_key DB_HOST
    php artisan config:clear --no-interaction 2>/dev/null || true
    tries=0
  fi
  if [ "$tries" -ge 30 ]; then
    echo "Could not connect to Postgres."
    exit 1
  fi
  sleep 2
done

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

exec php artisan serve --host=0.0.0.0 --port=8000