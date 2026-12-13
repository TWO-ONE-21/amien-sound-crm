#!/usr/bin/env bash
# Script helper deploy DOM Cloud (jalankan via: . amien-sound-crm/deploy-domcloud.sh)
if [ -d "amien-sound-crm" ]; then
    cd amien-sound-crm || return 1
fi

printf 'CI_ENVIRONMENT = production\napp.baseURL = "https://%s/"\ndatabase.default.hostname = localhost\ndatabase.default.database = "%s"\ndatabase.default.username = "%s"\ndatabase.default.password = "%s"\ndatabase.default.DBDriver = MySQLi\ndatabase.default.port = 3306\n' \
    "$DOMAIN" "$DATABASE" "$USERNAME" "$MYPASSWD" > .env || return 1

composer install --no-dev --optimize-autoloader || return 1
chmod -R 775 writable public/uploads || return 1
php spark migrate --all || return 1
php spark app:seed-awal || return 1
