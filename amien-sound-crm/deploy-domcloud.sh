#!/usr/bin/env bash
# Script helper deploy DOM Cloud (jalankan via: . amien-sound-crm/deploy-domcloud.sh)
if command -v git >/dev/null 2>&1 && [ -d ".git" ]; then
    git config core.filemode false || true
fi

if [ -d "amien-sound-crm" ]; then
    cd amien-sound-crm || return 1
fi

if [ -n "${DOMAIN:-}" ] && [ -n "${DATABASE:-}" ] && [ -n "${USERNAME:-}" ] && [ -n "${MYPASSWD:-}" ]; then
    printf 'CI_ENVIRONMENT = production\napp.baseURL = "https://%s/"\ndatabase.default.hostname = localhost\ndatabase.default.database = "%s"\ndatabase.default.username = "%s"\ndatabase.default.password = "%s"\ndatabase.default.DBDriver = MySQLi\ndatabase.default.port = 3306\n' \
        "$DOMAIN" "$DATABASE" "$USERNAME" "$MYPASSWD" > .env || return 1
elif [ ! -f ".env" ]; then
    echo "File .env belum ada dan variabel environment DOM Cloud tidak tersedia." >&2
    return 1
fi

composer install --no-dev --optimize-autoloader || return 1
chmod -R 775 writable public/uploads || return 1
php spark migrate --all || return 1
php spark app:seed-awal || return 1
