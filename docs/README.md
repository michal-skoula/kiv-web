# Dokumentace

Zdroj dokumentace semestrální práce. Výsledek je `dokumentace.pdf` v této složce.

## Sestavení PDF

Potřeba je jen Docker, na Macu Docker Desktop nebo OrbStack. Z kořene projektu:

```sh
composer docs
```

nebo bez Composeru:

```sh
sh docs/build.sh
```

První spuštění sestaví malý obraz `kiv-web-docs:1` z `docs/Dockerfile`, což trvá asi minutu. Další sestavení PDF trvá pár sekund. Obraz vychází z `pandoc/typst` a přidává Graphviz pro diagramy a Python pro generátor ER diagramu. Obraz existuje pro amd64 i arm64, takže na Macu s Apple Silicon běží nativně.

Skript udělá čtyři kroky:

1. `tools/er_diagram.py` spustí bloky UP všech migrací z `db/Migrations/` v paměťové databázi SQLite a z výsledného schématu vygeneruje `diagrams/er.dot`.
2. Graphviz převede každý `diagrams/*.dot` na `images/*.svg`.
3. `tools/readme_screenshots.py` přepíše blok se snímky v `README.md` v kořeni projektu.
4. Pandoc spojí kapitoly `kapitoly/*.md` v pořadí podle čísla, přidá údaje z `metadata.yaml` a přes Typst vytvoří `dokumentace.pdf`.

Obraz se smaže příkazem `docker image rm kiv-web-docs:1`.

## Co kde je

| Cesta | Obsah |
|---|---|
| `metadata.yaml` | jméno, e-mail, datum a URL na titulní straně. Jediné místo s osobními údaji. |
| `kapitoly/` | text dokumentace v Markdownu, jeden soubor na kapitolu |
| `diagrams/` | zdroje diagramů pro Graphviz. `er.dot` je generovaný, ostatní se píšou ručně. |
| `images/` | diagramy převedené na SVG. Generuje je build, ručně se neupravují. |
| `screenshots/` | snímky obrazovky, viz níže |
| `template.typ` | šablona Typst: písma, okraje, titulní blok, styl tabulek |
| `tools/filters.lua` | filtr Pandocu: zástupné rámečky pro chybějící snímky, bloky `::: doplnit`, nedělitelné mezery za jednopísmennými předložkami |
| `tools/er_diagram.py` | generátor ER diagramu z migrací |
| `tools/readme_screenshots.py` | doplní snímky obrazovky do `README.md` v kořeni projektu |
| `assets/` | zástupné obrázky pro chybějící snímky v `README.md` |
| `Dockerfile`, `build.sh` | prostředí a skript sestavení |

## Co je potřeba doplnit

Hledejte text `DOPLNIT`. V PDF je zvýrazněný žlutě.

- `metadata.yaml`: `author`, `email`, `date` a `url`.
- `kapitoly/07-instalace.md`: oddíl o nasazení přes Docker Compose, až bude hotové.
- Snímky obrazovky.

## Snímky obrazovky

Kapitola `kapitoly/08-ukazky.md` čeká na sedm snímků. Stačí uložit soubor se správným jménem do `screenshots/` a znovu sestavit PDF. Dokud soubor chybí, PDF na jeho místě ukáže čárkovaný rámeček s cestou k očekávanému souboru.

| Soubor | Co zachytit | Formát |
|---|---|---|
| `01-prihlaseni.png` | přihlášení do mobilní části, `/login` | telefon, na výšku |
| `02-mapa.png` | mapa oznamovatele s otevřenými hlášeními, `/` | počítač, na šířku |
| `03-nove-hlaseni-mobil.png` | formulář nového hlášení, `/issues/create` | telefon, na výšku |
| `04-detail-hlaseni.png` | detail hlášení s fotkami a komentáři, `/issues/{id}` | počítač, na šířku |
| `05-ukoly-technika.png` | úkoly technika, `/tasks` | telefon, na výšku |
| `06-fronta-dispecera.png` | fronta dispečera s filtry, `/admin/reports` | počítač, na šířku |
| `07-sprava-uzivatelu.png` | správa uživatelů, `/admin/users` | počítač, na šířku |

Snímky `02-mapa` a `03-nove-hlaseni-mobil` se objeví i v `README.md` v kořeni projektu. Dokud chybí, README ukazuje zástupné obrázky z `assets/`.

Místo `.png` může mít soubor příponu `.jpg`, `.jpeg` nebo `.webp`, filtr si ho najde sám. Snímky na výšku se v PDF skládají po třech vedle sebe. Patří k tomu atribut `width=32%` v Markdownu. Snímek bez atributu `width` zabere celou šířku stránky.
