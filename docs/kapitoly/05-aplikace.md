# Architektura aplikace v `src/`

Aplikace je MVC postavené na frameworku. Modely v `src/Models/` mapují tabulky, kontrolery v `src/Http/Controllers/` zpracují požadavek a šablony v `src/Views/` vykreslí HTML.

## Routy a přístup podle rolí

Routy jsou v `src/Http/routes.php` a `src/Http/auth.php`. Oprávnění se nekontrolují v kontrolerech, ale už při registraci routy. Každá role má vlastní podtřídu `Route`, která v konstruktoru přidá middleware a u administrace i prefix `/admin`.

| Třída routy          | Prefix   | Kdo projde                            |
|----------------------|----------|---------------------------------------|
| `Route`              |          | kdokoli, přihlášení a registrace      |
| `AuthedRoute`        |          | přihlášený uživatel s libovolnou rolí |
| `ReporterRoute`      |          | oznamovatel                           |
| `DispatcherRoute`    | `/admin` | dispečer                              |
| `AdministratorRoute` | `/admin` | administrátor                         |

Zápis `AdministratorRoute::get('/stops/{stop%m}', StopFormController::class)` tak vytvoří routu `/admin/stops/{stop%m}`, kterou otevře jen administrátor. Funguje to díky tomu, že pojmenované konstruktory v `Route` vytvářejí objekt přes `new static`.

Middleware aplikace jsou tři. `MustBeAuthenticated` pošle nepřihlášeného uživatele na přihlášení a u požadavku GET si do session uloží adresu, kam chtěl jít, aby ho tam přihlášení vrátilo. `MustHaveRole::of(Role ...$roles)` vrátí 403 uživateli bez požadované role. `RedirectIfAuthenticated` pošle přihlášeného uživatele z přihlašovací stránky na domovskou stránku jeho role.

## Přihlášení

Třída `App\Objects\Auth` drží v session jen id uživatele. Model načte z databáze jednou za požadavek, takže změna role nebo deaktivace účtu platí od dalšího požadavku. `attemptLogin()` ověří heslo funkcí `password_verify()` a odmítne deaktivovaný účet. Na chybný e-mail i chybné heslo odpoví stejnou hláškou, aby formulář neprozradil, které účty existují.

Přihlášení do mobilní části a do administrace sdílí kód. `AdminLoginController` dědí z `LoginController` a přepíše jen konstanty `LOGIN_URL` a `ROLES`. Rodič je čte přes `static::`, takže se použijí hodnoty podtřídy. Role se kontroluje až po ověření hesla, aby formulář neprozradil, které účty patří zaměstnancům.

## Kontrolery

Každý kontroler obsluhuje jednu akci a má jedinou metodu `handle()`. Kontrolerů je přes třicet a jsou rozdělené do složek podle části aplikace.

| Složka | Kontrolery |
|------------------------------|----------------------------------------------------------------------|
| `Auth/` | přihlášení a odhlášení pro obě části, registrace |
| `Issues/` | mapa, nové hlášení, uložení, seznam vlastních hlášení, detail, komentář, zahájení opravy, vyřešení, smazání |
| `Tasks/` | seznam úkolů technika |
| `Admin/` | fronta hlášení, detail, přidělení technika, změna stavu, komentář, smazání |
| `Admin/Users/` | seznam uživatelů, změna role, deaktivace a aktivace |
| `Admin/Stops/`, `Admin/Routes/` | seznam, formulář pro nový i upravovaný záznam, uložení, smazání |
| kořen | vydání fotky hlášení a fotky zastávky po kontrole oprávnění |

Formuláře používají vzor POST, přesměrování, GET. Kontroler po neúspěšné validaci přesměruje zpět na formulář s chybami a původním vstupem ve flash session. Po úspěchu přesměruje na výsledek se zprávou `flash('status', ...)`. Obnovení stránky tak nikdy neodešle formulář znovu.

## Modely a enumy

| Třída | Tabulka | Relace a chování |
|-----------------|---------------|--------------------------------------------------------------------|
| `User` | `users` | `reports()`, `assignedReports()`, `comments()`. Heslo je privátní vlastnost, aby se nedostalo do výpisu ani logu. `User::make()` heslo zahashuje bcryptem. |
| `Report` | `reports` | `user()`, `technician()`, `resolver()`, `stop()`, `category()`, `images()`, `comments()`. Hlídá přechody stavů. |
| `Image` | `images` | `report()`. Vlastnost `file` je typu `File`. |
| `Comment` | `comments` | `report()`, `user()` |
| `Category` | `categories` | `reports()` |
| `Stop` | `stops` | `reports()`, `routes()` přes vazební tabulku. Volitelná fotka typu `File`. |
| `TransportRoute` | `routes` | `routeStops()`, `stops()` seřazené podle pořadí na lince |
| `RouteStop` | `route_stops` | `route()`, `stop()` |

Model linky se jmenuje `TransportRoute`, protože název `Route` už patří třídě routy ve frameworku.

Enum `Role` je celočíselný. Oznamovatel má hodnotu 10, technik 15, dispečer 20 a administrátor 30. Každý případ zná svůj český název a domovskou stránku. Enum `Vehicle` používá kódy `route_type` z GTFS, třeba 0 pro tramvaj a 1 pro metro.

![Stavy hlášení a role, které smějí daný přechod provést.](images/report-status.svg){width=88%}

Enum `ReportStatus` popisuje stavový automat. Metoda `canMoveTo()` říká, které přechody existují. `Report::canBeMovedBy()` k tomu přidává, kdo je smí provést. Dispečer smí každý existující přechod. Přidělený technik smí jen zahájit opravu. Autor hlášení ho smí jen označit jako vyřešené. Vlastnost `status` má viditelnost `private(set)`, takže ji nikdo mimo model nepřepíše a jedinou cestou ke změně je `Report::moveTo()`. Ta při uzavření hlášení zapíše současně kdo, kdy a jak ho uzavřel do sloupců `resolved_by`, `resolved_at` a `resolution`.

## Šablony a front end

Šablony dědí ze dvou layoutů. `layouts/app.html.twig` je mobilní část pro oznamovatele a techniky, `layouts/admin.html.twig` je administrace. Twig automaticky escapuje každou vypsanou hodnotu. Framework do něj přidává funkce `flash()`, `error()` a `old()`, aplikace funkci `auth_user()`.

Styly jsou utility třídy Tailwind CSS přímo v šablonách. Opakované prvky jako pole formuláře, tlačítka, tabulky a štítky stavů jsou komponenty v `public/styles.css`. Mapa v `public/js/map.js` dostane zastávky, linky a otevřená hlášení jako JSON v atributu `data-` elementu mapy, takže nepotřebuje další požadavek na server. Poloha mapy a hledaný text se přenášejí v URL parametrech `lat`, `lon`, `z` a `q`. Návrat z formuláře nového hlášení tak otevře mapu na stejném místě.

## Bezpečnost

- **XSS.** Twig escapuje výstup. Data pro mapu jdou přes filtr `json_encode` do atributu, který Twig také escapuje.
- **SQL injection.** Hodnoty od uživatele jdou do dotazu jen přes zástupné znaky `?` a pole `bindings`, které PDO předá odděleně od SQL.
- **Hesla.** Hash bcrypt přes `password_hash()` s `PASSWORD_BCRYPT`, ověření přes `password_verify()`.
- **Session.** Nové id session po přihlášení, smazání session po odhlášení.
- **Soubory.** Typ se zjišťuje z obsahu, jméno je náhodné, soubory leží mimo `public/` a fotku hlášení vydá kontroler jen autorovi, přidělenému technikovi, dispečerovi a administrátorovi.
