# Framework v `core/`

Nejzábavnější částí tvorby semestrální práce pro mě byla stavba vlastního frameworku. Framework tvoří také většinu kódu práce, konkrétně 68,9 % všech řádků kódu v souborech `.php`. Inspiroval jsem se mě dobře známým Laravelem, takže je mu spousta API frameworku dost podobná, s úpravami dle mých preferencí. ORM se spíš podobá zjednodušené Doctrine ze Symfony.

Routy se zapisují jako `Route::get('/issues', IssueIndexController::class)` a modely se ukládají voláním `$report->save()`. Vnitřek je vlastní a nezná aplikaci, kterou pohání. Jediné místo, kde core předpokládá něco o aplikaci, je jmenný prostor modelů `App\Models` pro binding parametrů rout.

![Zjednodušený diagram tříd frameworku a míst, kde se na něj napojuje aplikace. Plná šipka s prázdným hrotem je dědičnost, čárkovaná implementace rozhraní nebo použití.](images/classes.svg)

## Životní cyklus požadavku

![Cesta požadavku od `public/index.php` po odeslání odpovědi.](images/lifecycle.svg){width=82%}

1. Webový server pošle každý požadavek, který nemíří na existující statický soubor, do `public/index.php`.
2. `Application::bootstrap()` nastaví časové pásmo, načte `.env`, vytvoří `Logger` podle `LOG_LEVEL`, připojí SQLite přes PDO a připraví prostředí Twig. PDO má zapnuté vyhazování výjimek, výchozí režim `FETCH_ASSOC` a kontrolu cizích klíčů `PRAGMA foreign_keys = ON`. Nakonec spustí session a uloží instanci aplikace do fasády `App`.
3. `handleHttpRequest()` vytvoří `Router`. Ten si od `Request::current()` vezme objekt požadavku, který vznikne jednou ze superglobálních polí `$_SERVER`, `$_GET`, `$_POST`, `$_COOKIE` a `$_FILES`. Pak router načte `src/Http/routes.php` a každé volání `Route::get()` nebo `Route::post()` v něm zaregistruje jednu routu.
4. `RouteResolverService` projde routy se stejnou HTTP metodou a vrátí první, jejíž segmenty sedí na URL. Když žádná nesedí, odpoví fallback kontroler. V produkci vrací 404, při vývoji ladicí stránku s obsahem požadavku a session.
5. Router spustí middleware. Nejdřív výchozí `PostMaxSizeFix`, pak middleware routy. Každý vrací `null`, když požadavek pustí dál, nebo hotovou `Response`, která se hned odešle.
6. `RouteParameterService` vytáhne z URL hodnoty parametrů a převede je na typ. `RouteObjectBindingService` u parametrů typu model načte objekt z databáze. Neexistující záznam skončí odpovědí 404.
7. Kontroler dostane `Request`, routu a parametry. Jeho metoda `handle()` vrátí buď `View`, nebo `Response`.
8. `View` se vykreslí na `Response`. `TwigView('issues.detail', [...])` vykreslí šablonu `src/Views/issues/detail.html.twig`. Chyba při vykreslení vrátí odpověď 500.
9. `Response::send()` nastaví hlavičky, cookies a stavový kód, vypíše tělo a ukončí skript.

## Routing a binding parametrů

Definice routy se dělí na segmenty podle `/`. Segment ve složených závorkách je parametr. Otazník na začátku znamená nepovinný parametr, který smí být jen na konci. Přípona za znakem `%` určuje typ.

| Zápis                     | Hodnota v kontroleru                       |
|---------------------------|--------------------------------------------|
| `{name}` nebo `{name%s}`  | řetězec                                    |
| `{id%i}`                  | celé číslo                                 |
| `{ids%i[]}`, `{tags%s[]}` | pole čísel nebo řetězců oddělených čárkou  |
| `{report%m}`              | model `App\Models\Report` načtený podle id |
| `{report%m[]}`            | pole modelů, chybějící id vrátí 404        |
| `{?page%i}`               | nepovinný parametr, chybí-li, je `null`    |

Kontrola typu probíhá už při hledání routy. URL `/issues/abc` tedy routu `/issues/{report%m}` nenajde a skončí jako neexistující stránka. Které typy se načítají z databáze, určuje atribut `#[BoundBy(ModelResolver::class)]` přímo na případu enumu `SegmentDataType`. Nový druh bindingu tak stačí přidat jako další případ enumu a třídu s rozhraním `BindingResolver`.

Routa může mít middleware, buď jako název třídy, nebo jako instanci, když middleware potřebuje parametry: `->middleware(MustHaveRole::of(Role::Technician))`. Middleware implementuje rozhraní `Middleware` s jedinou metodou `handle(Request): ?Response`.

## Request, Response a session

`Request` je singleton objekt obalující funkce standardního PHP requestu do jednotného API. Kromě URI, metody a hlaviček nese pole `params` z query stringu, `form` z těla formuláře a `files` s nahranými soubory. `Response` má pojmenované konstruktory `ok()`, `redirect()`, `notFound()`, `forbidden()`, `serverError()` a `file()` a plynulé metody pro hlavičky a cookies.

`Session` obaluje `$_SESSION`. Krátkodobé hodnoty pro příští požadavek, flash zprávy, drží ve dvou seznamech klíčů. Klíč zapsaný v požadavku N se při startu požadavku N+1 přesune ze seznamu nových do seznamu starých a při startu požadavku N+2 se smaže. Na tom stojí obvyklý vzor zpracování formuláře:

```php
return Response::redirect('/issues/create')
    ->flash('message', 'Ukázka flash message')
    ->withErrors(['description' => 'Popište, co je špatně.'])
    ->withOldInput($this->request->form);
```

Šablona po přesměrování přečte chyby a původní hodnoty funkcemi `error('description')` a `old('description')`, které framework registruje do Twigu. `withOldInput()` vynechá pole, jejichž název obsahuje `password`. Při přihlášení se volá `regenerate()`, které vydá nové id session. Odhlášení volá `invalidate()`, které session vymaže.

## Nahrávání souborů

`Request` převede `$_FILES` na objekty `FileUpload`, i pro pole `images[]` s více soubory. Kód chyby z PHP se převede na enum `UploadStatusCode`, takže kontroler rozliší soubor nad limit, přerušené nahrávání a nevybraný soubor. MIME typ zjišťuje `finfo` z obsahu souboru, ne z názvu ani z hlavičky od prohlížeče. Enum `FileExtension` z něj odvodí příponu a povolí jen JPEG, PNG a GIF.

`FileUpload::save()` přesune soubor do `storage/uploads/` pod náhodným jménem ze 16 šestnáctkových znaků a vrátí objekt `File`. `File` implementuje rozhraní `ModelPropertySerializable`, takže ho model uloží do sloupce jako cestu a při načtení z ní objekt znovu sestaví. Soubory vydává kontroler přes `Response::file()` až po kontrole oprávnění.

Middleware `PostMaxSizeFix` řeší případ, kdy tělo požadavku přesáhne `post_max_size`. PHP v takovém případě tiše zahodí celé `$_POST` i `$_FILES`. Middleware porovná hlavičku `Content-Length` s limitem a vrátí odpověď 413.

## ORM

ORM je Active Record (ve skutečnosti vymyšlený z vlastní hlavy, otázkou "co mě štve na Eloquent v Laravelu" což byly chybějící striktní typování, intellisense a viditelnost), což mě přivedlo nevědomky ke spoustě pattern z ORM ve stylu Active Record. Model dědí z `Core\ORM\Model`, nastaví statickou vlastnost `$table` a sloupce označí atributem `#[Orm]`. Název vlastnosti je název sloupce, typ vlastnosti určuje převod hodnoty.

```php
class Report extends Model
{
    public static string $table = 'reports';

    #[Orm] public int $stop_id;
    #[Orm] private(set) ReportStatus $status;
    #[Orm] public DateTimeImmutable $created_at;

    #[BelongsTo(Stop::class, 'stop_id')]
    public function stop(): Stop { return $this->getRelated('stop'); }

    /** @return Image[] */
    #[HasChildren(Image::class, 'report_id')]
    public function images(): array { return $this->getRelated('images'); }
}

class User extends Model
{
    public static string $table = 'users';

    #[Orm] private(set) string $email {
        set => self::normalizeEmail($value);
    }

    #[Orm] private string $password {
        set => password_hash($value, PASSWORD_BCRYPT);
    }
}
```

Viditelnost a property hooky z PHP 8.4 tu dělají práci, kterou by jinak musely dělat settery. `private(set)` jde číst odkudkoli, ale zapsat jen zevnitř třídy, takže stav hlášení se dá změnit jen metodou `moveTo()`, která hlídá povolené přechody. Hook na `email` ho normalizuje při každém přiřazení a hook na `password` heslo zahashuje. Heslo je navíc `private`, takže se nedostane do `toArray()`, šablony ani výpisu objektu.

Převod mezi sloupcem a vlastností řídí `PropertySerializationService` podle typu vlastnosti. `DateTimeImmutable` se ukládá jako řetězec ISO 8601, backed enum jako svoje hodnota, `bool` jako 0 a 1, pole jako JSON a třída s rozhraním `ModelPropertySerializable` přes vlastní metody. `int`, `float` a `string` projdou beze změny. Union a intersection typy ORM odmítne výjimkou.

- **Čtení.** `select()` přijímá části dotazu jako pojmenované argumenty `where`, `orderBy`, `limit` a hodnoty pro zástupné znaky `?` v `bindings`. Nad ním stojí `find()`, `findOrFail()`, `findAll()`, `all()`, `first()` a `latest()`. Řádky se na objekty mapují přes reflexi metodou `setRawValue()`, která property hooky nespustí. Hodnoty z databáze už jsou ve finální podobě a hook na `password` by jinak zahashoval už uložený hash.
- **Zápis.** `save()` u nového modelu provede `INSERT ... RETURNING id` a doplní `created_at`, pokud ho model má. U načteného modelu porovná aktuální hodnoty se snímkem z načtení a `UPDATE` zapíše jen změněné sloupce. `delete()` smaže řádek podle id.
- **Relace.** Metoda s atributem `#[BelongsTo]` znamená, že cizí klíč je v tomto modelu, `#[HasChildren]` znamená, že je v souvisejícím modelu. Návratový typ metody určuje, jestli vrací jeden model, nebo pole. Výsledek se při prvním volání uloží, druhé volání už dotaz nespouští.
- **Eager loading.** `Report::select(..., with: ['stop', 'images'])` načte každou relaci pro všechny modely jedním dotazem s `IN (...)`. Seznam hlášení se tak načte konstantním počtem dotazů, ne jedním dotazem na řádek.

## Migrace a seedování

Migrace je soubor SQL s názvem `RRRR-MM-DD HH-MM-SS název.sql` ve složce `db/Migrations/`. Obsahuje blok UP a blok DOWN vymezené komentáři `-- START UP MIGRATION BLOCK --` a `-- END UP MIGRATION BLOCK --`. Migrátor si v tabulce `migrations` pamatuje spuštěné soubory a číslo dávky. Každá migrace běží v transakci spolu se zápisem do této tabulky, takže chyba v SQL nezanechá polovičatý stav.

| Příkaz                                       | Co dělá                                                |
|----------------------------------------------|--------------------------------------------------------|
| `php db/migrator migrate`                    | spustí migrace, které ještě neběžely, jako novou dávku |
| `php db/migrator rollback --steps=2`         | vrátí poslední dvě dávky, bez parametru jednu          |
| `php db/migrator fresh`                      | vrátí všechny migrace a spustí je znovu                |
| `php db/migrator status`                     | vypíše, které migrace běžely                           |
| `php db/migrator make --name=create_x_table` | vytvoří nový soubor migrace s prázdnými bloky          |

Příkazy, které mění schéma, mají atribut `#[PreventInProduction]`. Při `APP_ENV=production` je migrátor odmítne, pokud nedostanou přepínač `--force`.

`db/seed.php` spustí aplikaci a postupně načte soubory `db/Seeders/*_seeder.php` v pořadí podle čísla v názvu. Seedery vkládají data přes modely, například `User::new([...])->save()`, takže procházejí stejnými převody typů jako zbytek aplikace. Seeder fotek zkopíruje ukázkové obrázky do `storage/uploads/`.

## Ostatní části

- `App` je statická fasáda nad instancí aplikace. Dává přístup k databázi, loggeru, routeru, Twigu a cestám.
- `PathsManager` drží cesty k routám, šablonám, migracím a nahraným souborům relativně ke kořeni projektu. Chybějící cesta vyhodí výjimku s názvem setteru, který je potřeba zavolat.
- `Logger` zapisuje přes `error_log()` a zahodí zprávy pod nastavenou úrovní.
- `Console` obsahuje čtení argumentů ve tvaru `--klíč=hodnota` a enum `Status`, který ukončí skript se správným návratovým kódem.
