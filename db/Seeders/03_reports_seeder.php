<?php

/**
 * 30 demo reports, sent mostly by the reporters (user ids 3, 4, 5), across all 8 categories.
 *
 * Runs after 00_users_seeder.php and 02_categories_seeder.php, because foreign keys are enforced:
 * a report pointing at a user or category that doesn't exist yet would fail to save.
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Enums\ReportStatus;
use App\Models\Report;

// Keys are column names and values are in database format, the same as a row coming out of SELECT:
// dates as ISO 8601 strings. Enums can be given as the case itself.
$reports = [
    [
        'user_id' => 3,
        'category_id' => 1,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Anděl, nástupiště B: boční sklo přístřešku je rozbité, střepy jsou po celém chodníku.',
        'created_at' => '2026-11-21T02:40:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 2,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Florenc, autobusové nádraží: odjezdová tabule nad stáním 3 je od rána prázdná.',
        'created_at' => '2026-11-21T22:17:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 3,
        'status' => ReportStatus::REJECTED,
        'description' => 'Karlovo náměstí: jízdenkový automat nebere karty.',
        'created_at' => '2026-11-22T18:31:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 6,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Náměstí Míru: výtah do metra se zasekl dole.',
        'created_at' => '2026-11-23T15:22:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 4,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Palmovka: vitrína s jízdním řádem je posprejovaná, odjezdy nejdou přečíst.',
        'created_at' => '2026-11-24T10:50:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 5,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Hlavní nádraží, tramvajová zastávka: jízdní řád nočních linek je pořád ten letní.',
        'created_at' => '2026-11-25T06:55:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 7,
        'status' => ReportStatus::RESOLVED,
        'description' => 'I. P. Pavlova: lavičce na tramvajové zastávce chybí dvě prkna.',
        'created_at' => '2026-11-26T03:37:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 8,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Želivského: světlo v přístřešku nesvítí, po páté odpoledne je na zastávce úplná tma.',
        'created_at' => '2026-11-26T22:56:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 1,
        'status' => ReportStatus::NEW,
        'description' => 'Malostranské náměstí: přes zadní sklo přístřešku vede prasklina, vypadá to, že by mohlo vypadnout.',
        'created_at' => '2026-11-27T18:52:00+01:00',
    ],
    [
        'user_id' => 2,
        'category_id' => 2,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Národní třída: odjezdová tabule ukazuje včerejší tramvaje.',
        'created_at' => '2026-11-28T15:25:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 3,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Anděl, výstup z metra: obrazovka jízdenkového automatu zamrzla na výběru jazyka.',
        'created_at' => '2026-11-29T10:35:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 4,
        'status' => ReportStatus::REJECTED,
        'description' => 'Florenc: někdo polepil celý přístřešek plakáty na koncert.',
        'created_at' => '2026-11-30T06:22:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Palmovka: nájezd na tramvajové nástupiště blokuje rozbitá zábrana.',
        'created_at' => '2026-12-01T02:46:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 7,
        'status' => ReportStatus::NEW,
        'description' => 'Náměstí Míru: koš u zastávky přetéká a má ulomené víko.',
        'created_at' => '2026-12-01T21:47:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 8,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Hlavní nádraží: dvě ze tří lamp na nástupišti nesvítí.',
        'created_at' => '2026-12-02T17:25:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 5,
        'status' => ReportStatus::NEW,
        'description' => 'Karlovo náměstí: zastávka náhradní autobusové dopravy nemá vůbec žádný jízdní řád.',
        'created_at' => '2026-12-03T13:40:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 1,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Želivského: panel střechy přístřešku je prasklý a když prší, zatéká.',
        'created_at' => '2026-12-04T10:32:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 2,
        'status' => ReportStatus::NEW,
        'description' => 'I. P. Pavlova: odjezdová tabule bliká tak, že se nedá přečíst.',
        'created_at' => '2026-12-05T06:01:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 3,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Malostranské náměstí: jízdenkový automat tiskne prázdné jízdenky.',
        'created_at' => '2026-12-06T02:07:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 4,
        'status' => ReportStatus::NEW,
        'description' => 'Národní třída: mapa sítě v přístřešku je tak poškrábaná, že čísla linek nejsou vidět.',
        'created_at' => '2026-12-06T22:50:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Florenc, metro: výtah z linky C na autobusové nádraží se nahoře neotevírá.',
        'created_at' => '2026-12-07T18:10:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 7,
        'status' => ReportStatus::REJECTED,
        'description' => 'Anděl: na této zastávce by mělo být víc laviček.',
        'created_at' => '2026-12-08T14:07:00+01:00',
    ],
    [
        'user_id' => 2,
        'category_id' => 8,
        'status' => ReportStatus::NEW,
        'description' => 'Palmovka: ve vitríně s jízdním řádem nesvítí světlo, v noci se nedá přečíst.',
        'created_at' => '2026-12-09T10:41:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 5,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Hlavní nádraží: jízdní řád pořád uvádí linku 9, která tu během výluky nestaví.',
        'created_at' => '2026-12-10T05:52:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 1,
        'status' => ReportStatus::NEW,
        'description' => 'Náměstí Míru: malá díra ve skle přístřešku ve výšce hlavy.',
        'created_at' => '2026-12-11T01:40:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 2,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Želivského, autobusová zastávka: tabule hlásí „žádné odjezdy“, přitom autobusy dál přijíždějí.',
        'created_at' => '2026-12-11T22:05:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 6,
        'status' => ReportStatus::NEW,
        'description' => 'I. P. Pavlova: eskalátor na nástupiště stojí a je ohrazený páskou.',
        'created_at' => '2026-12-12T17:07:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 3,
        'status' => ReportStatus::REJECTED,
        'description' => 'Karlovo náměstí: automat mi strhl platbu z karty dvakrát.',
        'created_at' => '2026-12-13T12:46:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 4,
        'status' => ReportStatus::NEW,
        'description' => 'Malostranské náměstí: označník zastávky je ohnutý a otočený na špatnou stranu.',
        'created_at' => '2026-12-14T09:02:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 7,
        'status' => ReportStatus::NEW,
        'description' => 'Národní třída: lavička je celá od rozbitého skla.',
        'created_at' => '2026-12-15T05:55:00+01:00',
    ],
];

foreach($reports as $report) {
    Report::new($report)->save();
}
