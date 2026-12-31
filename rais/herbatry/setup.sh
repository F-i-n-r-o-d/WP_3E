#!/usr/bin/env bash
# Jednorázové nastavení HerbGo na čistém počítači (po rozbalení zipu).
set -e
cd "$(dirname "$0")"

# .env je skrytý soubor a při rozbalování se rád ztratí – vytvoříme ho, když chybí
[ -f .env ] || cp .env.example .env

# vendor/ je v zipu; když chybí, doinstalujeme ho
[ -d vendor ] || composer install

# APP_KEY je nutný, jinak je každá stránka 500
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force

[ -f database/database.sqlite ] || touch database/database.sqlite
php artisan migrate --force
[ -e public/storage ] || php artisan storage:link
php artisan optimize:clear

echo
echo "Hotovo. Spusť:  php artisan serve   a otevři http://127.0.0.1:8000"
