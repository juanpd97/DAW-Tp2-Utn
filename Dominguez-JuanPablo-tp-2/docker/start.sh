#!/usr/bin/env sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

sed -i "s/^DB_HOST=.*/DB_HOST=${DB_HOST:-db}/" .env
sed -i "s/^DB_PORT=.*/DB_PORT=${DB_PORT:-3306}/" .env
sed -i "s/^DB_DATABASE=.*/DB_DATABASE=${DB_DATABASE:-tp_2}/" .env
sed -i "s/^DB_USERNAME=.*/DB_USERNAME=${DB_USERNAME:-laravel}/" .env
sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD:-laravel}/" .env

if grep -q "^APP_KEY=$" .env; then
    php artisan key:generate --ansi --force
fi

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

if [ "${MIGRATE_ON_START:-true}" = "true" ]; then
    i=0
    until php artisan migrate --force; do
        i=$((i + 1))
        if [ "$i" -ge 20 ]; then
            echo "No se pudo ejecutar migrate tras varios intentos"
            exit 1
        fi
        echo "Esperando base de datos... intento $i/20"
        sleep 3
    done
fi

if [ "${LOAD_TEST_SQL_ON_START:-true}" = "true" ]; then
    sql_file="${TEST_SQL_PATH:-/var/www/html/testDBTp2.sql}"
    if [ -f "$sql_file" ]; then
        clientes_count=$(mysql \
            --skip-ssl \
            -h "${DB_HOST:-db}" \
            -P "${DB_PORT:-3306}" \
            -u "${DB_USERNAME:-laravel}" \
            -p"${DB_PASSWORD:-laravel}" \
            -D "${DB_DATABASE:-tp_2}" \
            -Nse "SELECT COUNT(*) FROM clientes;" 2>/dev/null | tr -d '[:space:]')

        if [ -z "$clientes_count" ] || [ "$clientes_count" = "0" ]; then
            echo "Importando datos de prueba desde $sql_file"
            mysql \
                --skip-ssl \
                -h "${DB_HOST:-db}" \
                -P "${DB_PORT:-3306}" \
                -u "${DB_USERNAME:-laravel}" \
                -p"${DB_PASSWORD:-laravel}" \
                -D "${DB_DATABASE:-tp_2}" < "$sql_file"
        else
            echo "Datos de prueba omitidos (clientes ya tiene ${clientes_count} registros)"
        fi
    fi
fi

exec apache2-foreground