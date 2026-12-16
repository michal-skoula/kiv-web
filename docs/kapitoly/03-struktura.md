# Adresářová struktura

```text
core/                 vlastní framework, nezávislý na aplikaci
  App/                Application (start aplikace), PathsManager (cesty)
  Console/            pomocné třídy pro příkazovou řádku: argumenty, návratové kódy
  Exceptions/         výjimky frameworku
  Facades/App.php     statický přístup ke službám: App::db(), App::log(), App::twig()
  Helpers/            Str a sdílené traity pro práci s cestami a URL
  Logging/            Logger a úrovně logování
  Migrations/         příkazy migrátoru: migrate, rollback, fresh, status, make
  ORM/                Model, atributy, relace, serializace vlastností
  Routing/            Router, Route, Request, Response, Session, nahrané soubory,
                      middleware, binding parametrů na modely
  Views/              rozhraní View, TwigView a JsonView
src/                  aplikace
  Enums/              Role, ReportStatus, Vehicle
  Http/routes.php     seznam rout aplikace
  Http/auth.php       routy přihlášení, registrace a odhlášení
  Http/Controllers/   kontrolery, jeden na každou routu, rozdělené podle části
  Http/Middleware/    MustBeAuthenticated, MustHaveRole, RedirectIfAuthenticated
  Models/             User, Report, Image, Comment, Category, Stop, TransportRoute,
                      RouteStop
  Objects/            Auth a třídy rout pro jednotlivé role
  Views/              šablony Twig: layouts, auth, issues, tasks, admin
db/
  Migrations/         SQL migrace s blokem UP a DOWN
  Seeders/            demo data, seřazená podle čísla v názvu, a fotky k nim
  migrator            konzolový migrátor: php db/migrator <příkaz>
  seed.php            spustí všechny seedery
public/               kořen webového serveru
  index.php           jediný vstupní bod všech požadavků
  styles.css          zdroj stylů pro Tailwind, sestavený výstup je output.css
  js/                 map.js, stop-picker.js, route-stops.js
  vendor/             Leaflet a MapLibre zkopírované z node_modules při sestavení
storage/              nahrané fotky v uploads/ a výstup testů pokrytí, mimo public/
tests/                testy Pest: routing, session, ORM, PathsManager
docs/                 tato dokumentace, diagramy a skript pro sestavení PDF
bin/deploy            spuštění, zastavení a reset aplikace v Dockeru
docker/               konfigurace Apache a PHP, vstupní skript kontejneru
Dockerfile            obraz aplikace na php:8.5-apache, .dockerignore k němu
compose.yml           kontejner aplikace a svazky pro databázi a fotky
.github/workflows/    docker.yml sestaví a publikuje obraz do ghcr.io
composer.json         PHP závislosti a skripty fresh, dev, build, tests, deploy
package.json          Tailwind, Leaflet a MapLibre
.env.example          vzor konfigurace
```

Nahrané soubory leží ve `storage/uploads/`, tedy mimo `public/`. Webový server je nevydá přímo, vždy jdou přes kontroler, který ověří oprávnění.
