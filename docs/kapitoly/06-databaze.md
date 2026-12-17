# Databáze

Databáze je jeden soubor SQLite, cestu určuje proměnná `DB_PATH` v `.env`. Schéma vzniká výhradně z migrací v `db/Migrations/`. Diagram níže vzniká přímo z nich. Skript `docs/tools/er_diagram.py` nejdřív vytvoří tabulku `migrations` stejným SQL jako migrátor, pak spustí bloky UP všech migrací v paměťové databázi a schéma přečte zpět přes `PRAGMA table_info` a `PRAGMA foreign_key_list`. Při každém sestavení dokumentace se diagram vytvoří znovu, takže odpovídá aktuálním migracím.

![ER diagram. PK je primární klíč, FK cizí klíč, UQ unikátní sloupec, NULL sloupec, který smí být prázdný. Na straně rodiče dvě čárky znamenají právě jeden záznam, čárka s kroužkem nejvýš jeden.](images/er.svg)

Časy se ukládají jako text ve formátu ISO 8601, protože SQLite nemá vlastní typ pro datum. Sloupec `role` obsahuje číslo z enumu `Role`, `status` řetězec z enumu `ReportStatus` a `routes.type` číslo z enumu `Vehicle`. Převod obstarává ORM podle typu vlastnosti v modelu.

| Tabulka | Obsah |
|-----------------|-----------------------------------------------------------------------------------|
| `users` | Účty všech rolí. E-mail je unikátní bez ohledu na velikost písmen díky `COLLATE NOCASE`. `password` je bcrypt hash, `is_disabled` blokuje přihlášení. |
| `categories` | Číselník druhů závad, například rozbité sklo přístřešku nebo nefunkční odjezdová tabule. Plní ho seeder. |
| `stops` | Zastávky. `gtfs_id` je unikátní identifikátor nástupiště z GTFS dat PID, `lat` a `lon` jsou souřadnice, `image` cesta k fotce zastávky. |
| `routes` | Linky. `short_name` je veřejné označení jako A nebo 22, `color` barva linky v hexadecimálním zápisu pro kreslení na mapě. |
| `route_stops` | Vazební tabulka M:N mezi linkami a zastávkami se sloupcem `position` pro pořadí zastávky na lince. Dvojice `route_id` a `position` je unikátní. Smazání linky nebo zastávky smaže i vazby. |
| `reports` | Hlášení. Odkazuje na autora `user_id`, zastávku, kategorii a volitelně na technika `assigned_to`. Sloupce `resolved_by`, `resolved_at` a `resolution` se vyplní při vyřešení nebo zamítnutí. |
| `images` | Fotky k hlášení, `file` je cesta k souboru ve `storage/uploads/`. Smazání hlášení smaže i záznamy fotek. |
| `comments` | Komentáře k hlášení s autorem. Smazání hlášení smaže i komentáře. |
| `migrations` | Technická tabulka migrátoru se seznamem spuštěných migrací a číslem dávky. Nevytváří ji migrace, ale migrátor sám, a v diagramu stojí samostatně, protože na ni nic neodkazuje. |

Integritu hlídá databáze. Každá vazba je cizí klíč a připojení zapíná `PRAGMA foreign_keys = ON`, bez kterého SQLite cizí klíče nekontroluje. Na všech sloupcích s cizím klíčem je index.
