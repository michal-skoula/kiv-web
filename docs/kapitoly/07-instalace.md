# Výchozí uživatelé

Seeder `db/Seeders/00_users_seeder.php` vytvoří tyto účty. Heslo každého účtu je část e-mailu před zavináčem. V databázi jsou hesla uložená jako bcrypt hash.

| Přihlášení | Heslo | Role | Kde se přihlásit |
|--------------------------------------|--------------------|------------------------|------------------|
| `admin@example.com` | `admin` | administrátor | `/admin/login` |
| `dispatcher@example.com` | `dispatcher` | dispečer | `/admin/login` |
| `technician@example.com` | `technician` | technik | `/login` |
| `tomas.kral@example.com` | `tomas.kral` | technik | `/login` |
| `reporter@example.com` | `reporter` | oznamovatel | `/login` |
| `jana.novakova@example.com` | `jana.novakova` | oznamovatel | `/login` |
| `petr.dvorak@example.com` | `petr.dvorak` | oznamovatel | `/login` |
| `karel.vavra@example.com` | `karel.vavra` | oznamovatel, deaktivovaný | nepřihlásí se |

Další seedery vytvoří 9 kategorií závad, 20 skutečných zastávek PID v centru Prahy, 16 skutečných linek různých druhů vozidel, z nichž 7 má seřazené zastávky, 30 hlášení ve všech čtyřech stavech, 26 komentářů a ukázkové fotky. Fotky pocházejí z Wikimedia Commons, autory a licence uvádí `db/Seeders/images/SOURCES.txt`.

# Instalace a spuštění

## Spuštění v Dockeru

Potřeba je jen Docker, na Macu a Windows Docker Desktop. Nejrychlejší cesta nepotřebuje ani stažený repozitář:

```sh
docker run --rm -p 127.0.0.1:8080:8080 ghcr.io/michal-skoula/kiv-web:latest
```

Aplikace pak běží na `http://localhost:8080`. První start sám vytvoří databázi a naplní ji demo daty.

Z kořene repozitáře spustí aplikaci `bin/deploy up`. Sestaví obraz a aplikaci pustí na portu 8080, jiný port nastaví `APP_PORT=9000 bin/deploy up`. Další příkazy jsou `down` pro zastavení se zachováním dat, `reset` pro návrat k demo datům, `logs`, `status` a `wipe`, který po potvrzení smaže všechna data. `APP_IMAGE=ghcr.io/michal-skoula/kiv-web:latest bin/deploy pull` spustí publikovaný obraz bez sestavení. Composer má aliasy `composer deploy`, `deploy:down`, `deploy:logs` a `deploy:reset`.

Obraz v `Dockerfile` vychází z `php:8.5-apache` a sestavuje se ve více fázích. Jedna fáze sestaví CSS Tailwindem, druhá nainstaluje PHP závislosti Composerem bez vývojových balíčků. Apache běží jako `www-data` na portu 8080 a vydává jen `public/`. Kontejner má pevně `APP_ENV=production` a `APP_DEBUG=false`. Databáze leží v `database/database.sqlite` na pojmenovaném svazku, nahrané fotky na svazku `storage`, takže `down` a nové spuštění data zachovají. Konfigurace Apache, PHP a vstupní skript jsou ve složce `docker/`. GitHub Actions v `.github/workflows/docker.yml` při každém pushi do `main` a u tagů `v*` sestaví obraz pro amd64 a arm64 a publikují ho do `ghcr.io/michal-skoula/kiv-web`.

## Ruční instalace

Potřeba je PHP 8.5 nebo novější s rozšířeními `pdo_sqlite`, `fileinfo` a `pcntl`, dále Composer a Node.js s npm. Starší PHP nestačí, protože kód používá operátor `|>` z PHP 8.5. Běžné instalace XAMPP mají starší verzi. Postup z kořene projektu:

```sh
composer install          # PHP závislosti
cp .env.example .env      # konfigurace, výchozí hodnoty stačí
composer build            # npm install, kopie Leafletu a MapLibre, sestavení CSS
composer fresh            # vytvoří databázi z migrací a naplní ji seedery
composer dev              # vývojový server na http://localhost:8000
```

`composer fresh` spustí `php db/migrator fresh` a `php db/seed.php`. Dá se pustit kdykoli znovu a databázi vrátí do výchozího stavu. `composer dev` spustí vestavěný server PHP s limity `upload_max_filesize=10M` a `post_max_size=64M` a vedle něj Tailwind, který při změně šablony přegeneruje CSS. Testy frameworku spustí `composer tests`.

Pro nasazení na jiný server je potřeba nastavit kořen webu na složku `public/` a přesměrovat všechny požadavky, které nemíří na existující soubor, na `public/index.php`. V `.env` patří `APP_ENV=production` a `APP_DEBUG=false`. Složky `db/` a `storage/` musí být zapisovatelné pro uživatele webového serveru.
