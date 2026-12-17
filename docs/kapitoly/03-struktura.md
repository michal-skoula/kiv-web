# Adresářová struktura

Některé adresáře jsem přeskočil pro lepší čitelnost.

```text
core/                 vlastní framework, nezávislý na aplikaci
  App/                Application (start aplikace), PathsManager (cesty)
  Console/            pomocné třídy pro příkazovou řádku: argumenty, návratové kódy
  Logging/            Logger a úrovně logování
  Migrations/         příkazy migrátoru: migrate, rollback, fresh, status, make
  ORM/                Model, atributy, relace, serializace vlastností
  Routing/            Router, Route, Request, Response, Session, nahrané soubory,
                      middleware, binding parametrů na modely
  Views/              rozhraní View, TwigView a JsonView
src/                  aplikace
  Enums/              Role, ReportStatus, Vehicle
  Http/
    Controllers/      kontrolery, jeden na každou routu, rozdělené podle části
    Middleware/       MustBeAuthenticated, MustHaveRole, RedirectIfAuthenticated
    auth.php          routy přihlášení, registrace a odhlášení uživatelů
    routes.php        seznam cest (rout) aplikace
  Models/             User, Report, Image, Comment, Category, Stop, TransportRoute,
                      RouteStop
  Objects/            Auth a třídy rout pro jednotlivé role
  Views/              šablony Twig: layouts, auth, issues, tasks, admin
db/
  Migrations/         SQL migrace s blokem UP a DOWN
  Seeders/            demo data
  migrator            konzolový migrátor CLI: php db/migrator <příkaz>
  seed.php            spustí všechny seedery
public/               kořen webového serveru
  index.php           entrypoint aplikace
  styles.css          zdroj stylů pro Tailwind, sestavený výstup je output.css
  js/                 map.js, stop-picker.js, route-stops.js
  vendor/             Leaflet a MapLibre zkopírované z node_modules při sestavení
storage/              nahrané fotky v uploads/ a výstup testů pokrytí, mimo public/ (1)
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

(1) Nahrané soubory leží ve `storage/uploads/`, tedy mimo `public/`. Webový server je nevydá přímo, vždy jdou přes kontroler, který ověří oprávnění.
