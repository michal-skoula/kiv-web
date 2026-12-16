<?php

/**
 * 30 demo reports, sent mostly by the reporters (user ids 3, 4, 5), across all 8 categories
 * and 10 of the stops from 02_stops_seeder.php.
 *
 * Runs last, because foreign keys are enforced: a report pointing at a user, category or stop
 * that doesn't exist yet would fail to save.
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
        'stop_id' => 1, // Anděl
        'assigned_to' => 6,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Nástupiště B: boční sklo přístřešku je rozbité, střepy jsou po celém chodníku.',
        'created_at' => '2026-11-21T02:40:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-21T22:40:00+01:00',
        'resolution' => 'Sklo vyměněné, střepy uklizené.',
    ],
    [
        'user_id' => 4,
        'category_id' => 2,
        'stop_id' => 2, // Florenc
        'status' => ReportStatus::RESOLVED,
        'description' => 'Autobusové nádraží: odjezdová tabule nad stáním 3 je od rána prázdná.',
        'created_at' => '2026-11-21T22:17:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-22T18:17:00+01:00',
        'resolution' => 'Tabule měla vypadlé napájení, technik ji restartoval.',
    ],
    [
        'user_id' => 5,
        'category_id' => 3,
        'stop_id' => 5, // Karlovo náměstí
        'status' => ReportStatus::REJECTED,
        'description' => 'Jízdenkový automat nebere karty.',
        'created_at' => '2026-11-22T18:31:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-23T14:31:00+01:00',
        'resolution' => 'Automat karty bere, chyba byla na straně banky.',
    ],
    [
        'user_id' => 3,
        'category_id' => 6,
        'stop_id' => 7, // Náměstí Míru
        'assigned_to' => 7,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Výtah do metra se zasekl dole.',
        'created_at' => '2026-11-23T15:22:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-24T11:22:00+01:00',
        'resolution' => 'Servis výtah opravil, jezdí.',
    ],
    [
        'user_id' => 4,
        'category_id' => 4,
        'stop_id' => 9, // Palmovka
        'status' => ReportStatus::RESOLVED,
        'description' => 'Vitrína s jízdním řádem je posprejovaná, odjezdy nejdou přečíst.',
        'created_at' => '2026-11-24T10:50:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-25T06:50:00+01:00',
        'resolution' => 'Vitrína je vyčištěná a jízdní řád vyměněný.',
    ],
    [
        'user_id' => 5,
        'category_id' => 5,
        'stop_id' => 3, // Hlavní nádraží
        'assigned_to' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Tramvajová zastávka: jízdní řád nočních linek je pořád ten letní.',
        'created_at' => '2026-11-25T06:55:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 7,
        'stop_id' => 4, // I. P. Pavlova
        'status' => ReportStatus::RESOLVED,
        'description' => 'Lavičce na tramvajové zastávce chybí dvě prkna.',
        'created_at' => '2026-11-26T03:37:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-26T23:37:00+01:00',
        'resolution' => 'Chybějící prkna jsou doplněná.',
    ],
    [
        'user_id' => 4,
        'category_id' => 8,
        'stop_id' => 10, // Želivského
        'assigned_to' => 7,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Světlo v přístřešku nesvítí, po páté odpoledne je na zastávce úplná tma.',
        'created_at' => '2026-11-26T22:56:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 1,
        'stop_id' => 6, // Malostranské náměstí
        'status' => ReportStatus::NEW,
        'description' => 'Přes zadní sklo přístřešku vede prasklina, vypadá to, že by mohlo vypadnout.',
        'created_at' => '2026-11-27T18:52:00+01:00',
    ],
    [
        'user_id' => 2,
        'category_id' => 2,
        'stop_id' => 8, // Národní třída
        'status' => ReportStatus::RESOLVED,
        'description' => 'Odjezdová tabule ukazuje včerejší tramvaje.',
        'created_at' => '2026-11-28T15:25:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-11-29T11:25:00+01:00',
        'resolution' => 'Tabule znovu načítá aktuální odjezdy.',
    ],
    [
        'user_id' => 4,
        'category_id' => 3,
        'stop_id' => 1, // Anděl
        'assigned_to' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Výstup z metra: obrazovka jízdenkového automatu zamrzla na výběru jazyka.',
        'created_at' => '2026-11-29T10:35:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 4,
        'stop_id' => 2, // Florenc
        'status' => ReportStatus::REJECTED,
        'description' => 'Někdo polepil celý přístřešek plakáty na koncert.',
        'created_at' => '2026-11-30T06:22:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-12-01T02:22:00+01:00',
        'resolution' => 'Plakáty nejsou závada zastávky, předali jsme to úklidové firmě.',
    ],
    [
        'user_id' => 5,
        'category_id' => 6,
        'stop_id' => 9, // Palmovka
        'assigned_to' => 7,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Nájezd na tramvajové nástupiště blokuje rozbitá zábrana.',
        'created_at' => '2026-12-01T02:46:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 7,
        'stop_id' => 7, // Náměstí Míru
        'status' => ReportStatus::NEW,
        'description' => 'Koš u zastávky přetéká a má ulomené víko.',
        'created_at' => '2026-12-01T21:47:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 8,
        'stop_id' => 3, // Hlavní nádraží
        'assigned_to' => 6,
        'status' => ReportStatus::RESOLVED,
        'description' => 'Dvě ze tří lamp na nástupišti nesvítí.',
        'created_at' => '2026-12-02T17:25:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-12-03T13:25:00+01:00',
        'resolution' => 'Obě lampy jsou opravené.',
    ],
    [
        'user_id' => 5,
        'category_id' => 5,
        'stop_id' => 5, // Karlovo náměstí
        'status' => ReportStatus::NEW,
        'description' => 'Zastávka náhradní autobusové dopravy nemá vůbec žádný jízdní řád.',
        'created_at' => '2026-12-03T13:40:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 1,
        'stop_id' => 10, // Želivského
        'assigned_to' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Panel střechy přístřešku je prasklý a když prší, zatéká.',
        'created_at' => '2026-12-04T10:32:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 2,
        'stop_id' => 4, // I. P. Pavlova
        'status' => ReportStatus::NEW,
        'description' => 'Odjezdová tabule bliká tak, že se nedá přečíst.',
        'created_at' => '2026-12-05T06:01:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 3,
        'stop_id' => 6, // Malostranské náměstí
        'status' => ReportStatus::RESOLVED,
        'description' => 'Jízdenkový automat tiskne prázdné jízdenky.',
        'created_at' => '2026-12-06T02:07:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-12-06T22:07:00+01:00',
        'resolution' => 'Došel papír, doplněno.',
    ],
    [
        'user_id' => 4,
        'category_id' => 4,
        'stop_id' => 8, // Národní třída
        'status' => ReportStatus::NEW,
        'description' => 'Mapa sítě v přístřešku je tak poškrábaná, že čísla linek nejsou vidět.',
        'created_at' => '2026-12-06T22:50:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 6,
        'stop_id' => 2, // Florenc
        'assigned_to' => 7,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Metro: výtah z linky C na autobusové nádraží se nahoře neotevírá.',
        'created_at' => '2026-12-07T18:10:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 7,
        'stop_id' => 1, // Anděl
        'status' => ReportStatus::REJECTED,
        'description' => 'Na této zastávce by mělo být víc laviček.',
        'created_at' => '2026-12-08T14:07:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-12-09T10:07:00+01:00',
        'resolution' => 'Nejde o závadu, návrh jsme předali oddělení vybavení zastávek.',
    ],
    [
        'user_id' => 2,
        'category_id' => 8,
        'stop_id' => 9, // Palmovka
        'status' => ReportStatus::NEW,
        'description' => 'Ve vitríně s jízdním řádem nesvítí světlo, v noci se nedá přečíst.',
        'created_at' => '2026-12-09T10:41:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 5,
        'stop_id' => 3, // Hlavní nádraží
        'assigned_to' => 6,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Jízdní řád pořád uvádí linku 9, která tu během výluky nestaví.',
        'created_at' => '2026-12-10T05:52:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 1,
        'stop_id' => 7, // Náměstí Míru
        'status' => ReportStatus::NEW,
        'description' => 'Malá díra ve skle přístřešku ve výšce hlavy.',
        'created_at' => '2026-12-11T01:40:00+01:00',
    ],
    [
        'user_id' => 5,
        'category_id' => 2,
        'stop_id' => 10, // Želivského
        'assigned_to' => 7,
        'status' => ReportStatus::IN_PROGRESS,
        'description' => 'Autobusová zastávka: tabule hlásí „žádné odjezdy“, přitom autobusy dál přijíždějí.',
        'created_at' => '2026-12-11T22:05:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 6,
        'stop_id' => 4, // I. P. Pavlova
        'status' => ReportStatus::NEW,
        'description' => 'Eskalátor na nástupiště stojí a je ohrazený páskou.',
        'created_at' => '2026-12-12T17:07:00+01:00',
    ],
    [
        'user_id' => 3,
        'category_id' => 3,
        'stop_id' => 5, // Karlovo náměstí
        'status' => ReportStatus::REJECTED,
        'description' => 'Automat mi strhl platbu z karty dvakrát.',
        'created_at' => '2026-12-13T12:46:00+01:00',
        'resolved_by' => 2,
        'resolved_at' => '2026-12-14T08:46:00+01:00',
        'resolution' => 'Dvojí platbu řeší zákaznické centrum, ne dispečink.',
    ],
    [
        'user_id' => 5,
        'category_id' => 4,
        'stop_id' => 6, // Malostranské náměstí
        'status' => ReportStatus::NEW,
        'description' => 'Označník zastávky je ohnutý a otočený na špatnou stranu.',
        'created_at' => '2026-12-14T09:02:00+01:00',
    ],
    [
        'user_id' => 4,
        'category_id' => 7,
        'stop_id' => 8, // Národní třída
        'status' => ReportStatus::NEW,
        'description' => 'Lavička je celá od rozbitého skla.',
        'created_at' => '2026-12-15T05:55:00+01:00',
    ],
];

foreach($reports as $report) {
    Report::new($report)->save();
}
