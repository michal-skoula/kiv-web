# Zadání

PID Závady je webová aplikace, přes kterou cestující hlásí závady na zastávkách Pražské integrované dopravy a ve které dopravce tyto závady řeší. Cestující na mapě najde zastávku, vybere druh závady, popíše ji a přiloží fotky. Dispečer hlášení třídí, přiděluje technikům a uzavírá. Technik vidí jen práci, která mu byla přidělena. Administrátor spravuje uživatele a číselník zastávek a linek.

Téma schválil vyučující ústně jako alternativu ke standardnímu zadání. Následující text zadání popisuje v rozsahu, ve kterém je aplikace hotová.

## Uživatelské role

Aplikace má čtyři role. Role se nedědí, každá má vlastní část aplikace a vlastní sadu oprávnění. Oznamovatel a technik se přihlašují na `/login` a používají mobilní část. Dispečer a administrátor se přihlašují na `/admin/login` a používají administraci, která je navržená pro počítač. Účet z jedné části se do druhé nepřihlásí.

**Nepřihlášený návštěvník** se může zaregistrovat a přihlásit. Registrace vždy vytvoří účet s rolí oznamovatel.

**Oznamovatel** je výchozí role nového účtu.

- Na mapě vidí zastávky, linky, které jimi projíždějí, a otevřená hlášení u každé zastávky.
- Odešle nové hlášení. Vybere zastávku, kategorii, napíše popis a přiloží libovolný počet fotek ve formátu JPEG, PNG nebo GIF.
- Vidí seznam svých hlášení s filtrem nevyřešená, s komentáři a všechna.
- U svého hlášení píše komentáře, označí ho jako vyřešené s popisem řešení a smaže ho, dokud není vyřešené.

**Technik** opravuje závady v terénu.

- Vidí seznam hlášení, která mu přidělil dispečer.
- Zahájí opravu, čímž hlášení přejde do stavu v řešení.
- Píše komentáře k přiděleným hlášením.

**Dispečer** řídí frontu hlášení.

- Vidí všechna hlášení. Hledá v popisu a v názvu zastávky, filtruje podle kategorie a stavu, řadí podle data, počtu fotek nebo počtu komentářů.
- Přidělí hlášení technikovi nebo přidělení zruší.
- Mění stav hlášení. Při vyřešení nebo zamítnutí musí napsat zdůvodnění.
- Píše komentáře a maže hlášení.

**Administrátor** spravuje účty a data o síti.

- Mění roli uživatelů, deaktivuje a znovu aktivuje účty. Deaktivovaný uživatel se nepřihlásí a jeho otevřená session přestane platit.
- Vytváří, upravuje a maže zastávky. Zastávka má název, GTFS identifikátor, souřadnice vybrané kliknutím do mapy, popis, odkaz a fotku.
- Vytváří, upravuje a maže linky. Linka má označení, název, druh vozidla, barvu a seřazený seznam zastávek.

## Data a operace

Hlavní tabulky jsou `users`, `reports` s přílohami v `images` a komentáři v `comments`, dále `stops`, `routes` a vazební tabulka `route_stops`. Číselník `categories` plní seeder. Podrobný popis tabulek je v kapitole o databázi.

Tabulka ukazuje, které operace CRUD může nad kterými daty dělat která role. C znamená vytvořit, R číst, U upravit a D smazat.

| Data | Oznamovatel | Technik | Dispečer | Administrátor |
|----------------|------------------------|---------------------|----------------------|-----------------|
| Uživatelé | C registrací | | | R, U role a aktivace |
| Hlášení | C, R vlastní, U vyřešit, D vlastní | R přidělená, U zahájit opravu | R, U přidělit a změnit stav, D | |
| Fotky hlášení | C s hlášením, R vlastní | R přidělená | R | |
| Komentáře | C, R u vlastních | C, R u přidělených | C, R | |
| Zastávky | R na mapě | | | C, R, U, D |
| Linky a jejich zastávky | R na mapě | | | C, R, U, D |
| Kategorie | R ve formuláři | | R ve filtru | |

Stav hlášení se mění jen povolenými přechody, popis stavového automatu je v kapitole o architektuře aplikace.

## Splnění požadavků předmětu

- Aplikace používá HTML5, CSS, PHP a SQL, volitelně JavaScript pro mapu a formuláře.
- Architektura je MVC s objekty. Kontrolery, modely i šablony jsou samostatné třídy a soubory.
- Každý požadavek vstupuje přes jediný soubor `public/index.php`, router podle URL vybere kontroler.
- Databáze je SQLite a přistupuje se k ní přes PDO.
- Šablony Twig escapují vypisované hodnoty, takže aplikace je chráněná proti XSS. Všechny hodnoty od uživatele jdou do SQL přes parametry `?`, takže je chráněná proti SQL injection.
- Hesla se ukládají jako bcrypt hash.
- Aplikace nahrává soubory: fotky k hlášení a fotku zastávky.
- Rozhraní je responzivní. Mobilní část je navržená pro telefon, administrace pro počítač a funguje i na telefonu.
- Aplikace má čtyři role.
- Aplikace nepoužívá žádný ucelený PHP framework. Routing, ORM, session, nahrávání souborů a migrace jsou napsané od nuly ve složce `core/`. Jako ekvivalent Bootstrapu slouží Tailwind CSS.
