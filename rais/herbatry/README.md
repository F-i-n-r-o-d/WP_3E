# HerbGo 🌿

Mapa rostlin: uživatelé přidávají nálezy (fotka + druh + poloha) a ostatní je vidí jako špendlíky na mapě.
Laravel + Tailwind + Alpine.js + Leaflet (OpenStreetMap), druhy se hledají přes veřejné API GBIF.

## Spuštění

```bash
composer install
cp .env.example .env          # pokud ještě nemáš .env
php artisan key:generate
php artisan migrate
php artisan storage:link      # bez tohoto se nezobrazí nahrané fotky!
npm install
npm run build                 # nebo npm run dev při vývoji
php artisan serve
```

Aplikace běží na http://localhost:8000 (po přihlášení se otevře mapa na `/map`).

## Testy

```bash
php artisan test
```
