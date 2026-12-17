# Co jsem se naučil

Práce mě naučila hlavně to, jak věci fungují pod kapotou. Mnohem líp teď rozumím reflexi v PHP a tomu, jak Laravel dělá velkou část své „magie“. Ne všechnu, ale dost na to, abych ji přestal brát jako kouzlo.

- **Routing.** Jak router z URL najde správnou routu, vytáhne z ní parametry a předá je kontroleru.
- **CLI nad PHP.** Migrátor je první konzolový nástroj, který jsem postavil nad vlastním frameworkem.
- **Atributy a reflexe.** Jak atributy fungují, jak je číst přes reflexi a jak díky nim může být kód přehledný a čitelný.
- **Návrhové vzory.** Singleton a další vzory, které mi framework normálně dodá hotové, jsem si musel napsat sám.
- **Twig.** Předtím jsem ho nepoužil. Teď ho poznám, rozumím mu a něco v něm napíšu.

Nejvíc jsem hrdý na ORM a routing, hlavně na to, jak spolu fungují. Routa umí z URL rovnou načíst model, takže kontroler dostane hotový objekt `Report`, ne jen číslo. Mapování z databáze přitom respektuje všechno, co člověk od obyčejné třídy čeká, včetně viditelnosti jako `private(set)`. Model se chová jako běžná třída a to, že data pocházejí z databáze, vlastně vůbec nemusíte vědět. To je na celé práci pro mě to nejlepší.
