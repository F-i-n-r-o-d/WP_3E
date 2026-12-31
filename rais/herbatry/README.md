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

## Pravidla přidávání a logování

- Rostlinu lze **přidat jen tam, kde uživatel stojí** – poloha se bere z GPS zařízení (přesnost do 100 m).
- Přidanou rostlinu vidí všichni a smazat ji může jen autor.
- Ostatní ji mohou **zalogovat** (vlastní fotka + poznámka), ale jen do 50 m od ní. Logy jsou v menu v části *Nalezené rostliny*.
- Hodnoty jdou změnit v `.env` (`HERBGO_MAX_ACCURACY`, `HERBGO_LOG_RADIUS`).
- Při vývoji na počítači bez GPS nastav `HERBGO_REQUIRE_NEARBY=false`, jinak se nic nepřidá.
- Geolokace v prohlížeči funguje jen na `localhost` nebo přes HTTPS.

## Atlas rostlin

V menu je *Atlas rostlin*: druhy se hledají přes GBIF a krátký popis se načítá z Wikipedie (česky, jinak anglicky) a na 7 dní se ukládá do souborové cache (`storage/framework/cache`).
