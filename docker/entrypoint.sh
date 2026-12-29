#!/usr/bin/env bash
set -euo pipefail

echo "[2rism-modx] Waiting for MariaDB (${DB_HOST:-db}:3306)..."
for i in $(seq 1 60); do
    if php -r 'try { new PDO("mysql:host=".(getenv("DB_HOST")?:"db").";dbname=".(getenv("DB_NAME")?:"modx"), getenv("DB_USER")?:"modx", getenv("DB_PASS")?:"modx_pass"); exit(0); } catch (Throwable $e) { exit(1); }' >/dev/null 2>&1; then
        echo "[2rism-modx] MariaDB is ready."
        break
    fi
    sleep 1
done

# 1. Copy MODX core files if not yet present
if [ ! -f /var/www/html/index.php ]; then
    echo "[2rism-modx] Copying MODX Revolution 3 files..."
    cp -a /usr/src/modx/. /var/www/html/
fi

# Ensure bind-mounted directories have proper ownership/permissions for cache & uploads
mkdir -p /var/www/html/core/cache /var/www/html/core/packages /var/www/html/assets/components
chown -R www-data:www-data /var/www/html/core/cache /var/www/html/core/packages /var/www/html/core/config /var/www/html/assets/components 2>/dev/null || true

# 2. Run unattended MODX 3 CLI setup if not installed yet
if [ ! -f /var/www/html/core/config/config.inc.php ]; then
    echo "[2rism-modx] Running unattended MODX 3 installation..."
    cp /var/www/scripts/setup-config.xml /tmp/setup-config.xml
    php /var/www/html/setup/index.php --installmode=new --config=/tmp/setup-config.xml --core_path=/var/www/html/core/
    rm -f /tmp/setup-config.xml
    rm -rf /var/www/html/setup
    echo "[2rism-modx] MODX 3 installation finished."
fi

# 3. Install Friendly URLs .htaccess
cp /usr/src/modx-htaccess /var/www/html/.htaccess

# 4. Install MODX extras (pdoTools 3 + MIGX 3) if not installed yet
if [ ! -f /var/www/html/core/cache/.tworism_packages_installed ]; then
    echo "[2rism-modx] Installing MODX packages (pdoTools + MIGX)..."
    php /var/www/scripts/install-packages.php || echo "[2rism-modx] Package installer finished with warnings (continuing)..."
    touch /var/www/html/core/cache/.tworism_packages_installed
fi

# 5. Run idempotent 2rism seeder (contexts EN/RU, TVs, templates, resources, custom tables)
echo "[2rism-modx] Running 2rism MODX seeder..."
php /var/www/scripts/seed.php

# 6. Clear MODX cache and fix cache ownership
rm -rf /var/www/html/core/cache/resource/* /var/www/html/core/cache/context_settings/* /var/www/html/core/cache/system_settings/* /var/www/html/core/cache/scripts/* 2>/dev/null || true
chown -R www-data:www-data /var/www/html/core/cache /var/www/html/core/packages /var/www/html/core/config /var/www/html/assets/components 2>/dev/null || true

echo "[2rism-modx] Ready! Starting Apache..."
exec "$@"
