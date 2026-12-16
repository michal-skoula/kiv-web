# PID Závady

Webová aplikace pro hlášení závad na zastávkách Pražské integrované dopravy. Cestující najde zastávku na mapě, popíše závadu a přiloží fotky. Dispečer hlášení třídí a přiděluje technikům, technik závadu opraví.

Pod aplikací běží vlastní minimalistický PHP framework napsaný od nuly. API má inspirované Laravelem, ale routing, ORM, session, nahrávání souborů i migrace jsou vlastní kód. Za běhu aplikace potřebuje jen dvě knihovny, Twig a phpdotenv.

Semestrální práce z předmětu KIV/WEB na ZČU v Plzni. Úplná dokumentace je v [`docs/dokumentace.pdf`](docs/dokumentace.pdf).

<!-- screenshots:start -->
<p align="center">
  <img src="docs/assets/screenshot-placeholder.svg" alt="Mapa zastávek oznamovatele s otevřenými hlášeními" width="64%">
  <img src="docs/assets/screenshot-placeholder-phone.svg" alt="Formulář nového hlášení na telefonu" width="25%">
</p>
<!-- screenshots:end -->

## Role

| Role | Co dělá |
|---|---|
| Oznamovatel | Na mapě vidí zastávky, linky a otevřená hlášení. Posílá hlášení s fotkami, sleduje a komentuje svá hlášení a označí je jako vyřešená. |
| Technik | Vidí hlášení, která mu přidělil dispečer, zahájí opravu a píše komentáře. |
| Dispečer | Spravuje frontu všech hlášení s vyhledáváním, filtry a řazením. Přiděluje techniky, mění stav, komentuje a maže hlášení. |
| Administrátor | Mění role uživatelů a deaktivuje účty. Vytváří, upravuje a maže zastávky a linky. |

Oznamovatel a technik používají mobilní část na `/login`, dispečer a administrátor administraci na `/admin/login`.

## Framework

- **Routing.** Typované parametry v definici routy, `{report%m}` rovnou načte model `Report` z databáze a neexistující id skončí jako nenalezená stránka.
- **Middleware.** Rozhraní s jednou metodou, která vrátí `null` nebo hotovou odpověď. Role se hlídají podtřídami `Route`, třeba `DispatcherRoute::get(...)`.
- **ORM.** Active Record nad PDO. Sloupce jsou vlastnosti s atributem `#[ORM]`, relace metody s `#[BelongsTo]` a `#[HasChildren]`, eager loading přes `with: [...]`. Enumy, data, pole i vlastní třídy se převádějí podle typu vlastnosti.
- **Session.** Flash zprávy, chyby validace a původní vstup formuláře pro jeden další požadavek.
- **Nahrávání souborů.** Typ podle obsahu souboru, náhodné jméno, úložiště mimo `public/`.
- **Migrace.** SQL soubory s blokem UP a DOWN, konzolový migrátor s dávkami a transakcemi.

## Technologie

PHP 8.5, SQLite přes PDO, Twig 3, Tailwind CSS 4, Leaflet s MapLibre a dlaždicemi OpenFreeMap, JavaScript bez frameworku, testy v Pestu. Zastávky a linky v demo datech pocházejí z otevřených GTFS dat PID.

## Rychlý start

Stačí Docker, na Macu a Windows Docker Desktop. Repozitář není potřeba stahovat:

```sh
docker run --rm -p 127.0.0.1:8080:8080 ghcr.io/michal-skoula/kiv-web:latest
```

Aplikace běží na <http://localhost:8080>. První start sám vytvoří databázi a naplní ji demo daty. Přihlaste se jako `reporter@example.com` s heslem `reporter`, další účty jsou [níže](#výchozí-uživatelé).

## Obsah adresářů

| Adresář nebo soubor | Obsah |
|---|---|
| `core/` | Framework: start aplikace, routing, middleware, Request, Response, session, nahrávání souborů, ORM, šablony, migrace, logování, konzolové pomocníky. |
| `src/` | Aplikace. `Http/routes.php` a `Http/auth.php` jsou routy, `Http/Controllers/` kontrolery, `Http/Middleware/` middleware, `Models/` modely, `Enums/` role a stavy hlášení, `Objects/` přihlášení a třídy rout pro role, `Views/` šablony Twig. |
| `db/` | `Migrations/` jsou SQL migrace, `Seeders/` demo data s fotkami, `migrator` konzolový migrátor, `seed.php` spouští seedery. Vzniká tu soubor `database.sqlite`. |
| `public/` | Kořen webového serveru. `index.php` je jediný vstupní bod, `styles.css` zdroj stylů, `js/` skripty mapy a formulářů. `output.css` a `vendor/` vzniknou při sestavení. |
| `storage/` | Nahrané fotky v `uploads/`. Soubory vydává kontroler po kontrole oprávnění. |
| `tests/` | Testy frameworku v Pestu. |
| `docs/` | Dokumentace v Markdownu, diagramy a skript, který z nich sestaví PDF. |
| `composer.json` | PHP závislosti a skripty `build`, `fresh`, `dev`, `tests`, `docs` a `deploy`. |
| `package.json` | Tailwind CSS, Leaflet a MapLibre. |
| `.env.example` | Vzor konfigurace. |
| `Dockerfile`, `.dockerignore` | Obraz aplikace na `php:8.5-apache`. |
| `compose.yml` | Kontejner aplikace a pojmenované svazky pro databázi a nahrané fotky. |
| `bin/deploy` | Skript pro spuštění, zastavení a reset aplikace v Dockeru. |
| `docker/` | Konfigurace Apache a PHP a vstupní skript kontejneru. |
| `.github/workflows/docker.yml` | GitHub Actions sestaví obraz pro amd64 a arm64 a publikuje ho do `ghcr.io/michal-skoula/kiv-web`. |

## Instalace v Dockeru

Z kořene repozitáře:

```sh
bin/deploy up             # sestaví obraz a spustí aplikaci na http://localhost:8080
```

| Příkaz | Co dělá |
|---|---|
| `bin/deploy up` | sestaví a spustí aplikaci, jiný port nastaví `APP_PORT=9000 bin/deploy up` |
| `bin/deploy down` | zastaví aplikaci, data ve svazcích zůstanou |
| `bin/deploy reset` | vrátí databázi a fotky do stavu demo dat |
| `bin/deploy logs`, `bin/deploy status` | logy a stav kontejneru |
| `bin/deploy wipe` | zastaví aplikaci a smaže všechna data, předtím se zeptá |
| `APP_IMAGE=ghcr.io/michal-skoula/kiv-web:latest bin/deploy pull` | spustí publikovaný obraz bez sestavení |

Stejné akce spouští i `composer deploy`, `composer deploy:down`, `composer deploy:logs` a `composer deploy:reset`.

Obraz vychází z `php:8.5-apache`. Sestavuje se ve více fázích, CSS sestaví Tailwind a PHP závislosti Composer bez vývojových balíčků. Apache běží jako `www-data` na portu 8080 a vydává jen složku `public/`. Kontejner má pevně `APP_ENV=production` a `APP_DEBUG=false`. Databáze SQLite leží v kontejneru v `database/database.sqlite` na pojmenovaném svazku, nahrané fotky na svazku `storage`.

## Instalace bez Dockeru

Potřeba je PHP 8.5 nebo novější s rozšířeními `pdo_sqlite`, `fileinfo` a `pcntl`, Composer a Node.js s npm. Starší PHP nestačí, kód používá operátor `|>` z PHP 8.5. Běžné instalace XAMPP mají starší verzi.

1. `composer install` nainstaluje PHP závislosti.
2. `cp .env.example .env` vytvoří konfiguraci. Výchozí hodnoty stačí, databáze bude v `db/database.sqlite`.
3. `composer build` nainstaluje npm balíčky, zkopíruje Leaflet a MapLibre do `public/vendor/` a sestaví CSS.
4. `composer fresh` vytvoří databázi a naplní ji demo daty. Spustí dva skripty:

   ```sh
   php db/migrator fresh     # vrátí všechny migrace a spustí je znovu
   php db/seed.php           # spustí seedery z db/Seeders v pořadí podle čísla v názvu
   ```

   Jde ho spustit kdykoli znovu, databáze se vrátí do výchozího stavu.
5. `composer dev` spustí vestavěný server PHP na <http://localhost:8000> a vedle něj Tailwind, který při změně šablony přegeneruje CSS.

Migrátor umí i `migrate`, `rollback --steps=N`, `status` a `make --name=nazev`, přehled vypíše `php db/migrator help`. Testy spustí `composer tests`.

Na jiném serveru nastavte kořen webu na `public/` a všechny požadavky, které nemíří na existující soubor, přesměrujte na `public/index.php`. V `.env` nastavte `APP_ENV=production` a `APP_DEBUG=false`. Složky `db/` a `storage/` musí být zapisovatelné pro uživatele webového serveru.

## Výchozí uživatelé

Heslo každého účtu je část e-mailu před zavináčem.

| Přihlášení | Heslo | Role | Přihlášení na |
|---|---|---|---|
| `admin@example.com` | `admin` | administrátor | `/admin/login` |
| `dispatcher@example.com` | `dispatcher` | dispečer | `/admin/login` |
| `technician@example.com` | `technician` | technik | `/login` |
| `tomas.kral@example.com` | `tomas.kral` | technik | `/login` |
| `reporter@example.com` | `reporter` | oznamovatel | `/login` |
| `jana.novakova@example.com` | `jana.novakova` | oznamovatel | `/login` |
| `petr.dvorak@example.com` | `petr.dvorak` | oznamovatel | `/login` |
| `karel.vavra@example.com` | `karel.vavra` | oznamovatel, deaktivovaný | nepřihlásí se |

## Dokumentace

PDF se sestaví jedním příkazem, potřeba je jen Docker:

```sh
composer docs             # nebo: sh docs/build.sh
```

Text je v `docs/kapitoly/*.md`. ER diagram se při každém sestavení vygeneruje z migrací. Snímky obrazovky stačí uložit do `docs/screenshots/` a sestavit znovu, objeví se v PDF i v tomto README. Podrobnosti jsou v [`docs/README.md`](docs/README.md).
