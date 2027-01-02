# Deník ochutnávek

Webová aplikace v Laravelu (MVC) pro evidenci, hodnocení a filtrování ochutnaných nápojů.

## Funkce
- registrace, přihlášení a odhlášení
- přidání, úprava a smazání nápoje (název, typ, hodnocení 1–5, datum, poznámka)
- hledání podle názvu, filtr podle typu a hodnocení, řazení
- každý uživatel vidí jen své záznamy

## Spuštění po naklonování
    composer install
    copy .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan serve

Na Linuxu/macOS místo `copy` použijte `cp`. Testy: `php artisan test`.
