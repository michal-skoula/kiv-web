# Použité technologie

| Technologie | Verze | Kde se používá |
|----------------------|----------|--------------------------------------------------------------------|
| PHP | 8.5 | Celý backend, framework v `core/` i aplikace v `src/`. Kód používá enumy, atributy, `readonly` třídy, asymetrickou viditelnost `private(set)` a pipe operátor `|>`. |
| SQLite přes PDO | 3 | Databáze v souboru `db/database.sqlite`. Připojení je třída `Pdo\Sqlite` v `core/App/Application.php`, dotazy skládá ORM v `core/ORM/`. |
| Twig | 3.31 | Šablony v `src/Views/`. Vykresluje je `core/Views/TwigView.php`. |
| vlucas/phpdotenv | 5.8 | Načtení konfigurace ze souboru `.env` při startu aplikace. |
| Tailwind CSS | 4.3 | Styly. Zdroj je `public/styles.css`, Tailwind CLI z něj sestaví `public/output.css`. |
| Leaflet | 1.9 | Interaktivní mapa zastávek v `public/js/map.js` a výběr polohy zastávky v `public/js/stop-picker.js`. |
| MapLibre GL a maplibre-gl-leaflet | 5.24 a 0.1 | Vykreslení vektorových dlaždic OpenFreeMap pod mapou Leafletu. |
| JavaScript bez frameworku | | Mapa, vyhledávání zastávek, editor seřazených zastávek linky v `public/js/route-stops.js`. |
| Docker a Apache | | Obraz na `php:8.5-apache`, `compose.yml` a skript `bin/deploy` pro spuštění. GitHub Actions obraz publikují do `ghcr.io`. |
| Composer a npm | | Závislosti a skripty. PHP balíčky v `composer.json`, front-endové nástroje v `package.json`. |
| Pest | 5.4 | Jednotkové testy frameworku v `tests/`. Jen pro vývoj. |
| PsySH, Symfony VarDumper | | Interaktivní konzole `composer repl` a ladicí stránka pro neexistující URL v režimu vývoje. Jen pro vývoj. |
| GTFS data PID | | Zastávky a linky v seederech pocházejí z otevřených dat PID, soubory `stops.txt` a `routes.txt`. |

Twig a phpdotenv jsou jediné knihovny, které aplikace potřebuje za běhu. Router, ORM, session, nahrávání souborů, migrace, logování a konzolové příkazy jsou vlastní kód.
