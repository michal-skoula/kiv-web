<?php

use App\Models\Comment;

$comments = [
    ['report_id' => 1, 'user_id' => 2, 'body' => 'Předáno technikům, sklo vymění dnes dopoledne.', 'created_at' => '2026-11-21T08:15:00+01:00'],
    ['report_id' => 1, 'user_id' => 2, 'body' => 'Sklo je vyměněné, střepy uklizené.', 'created_at' => '2026-11-21T13:40:00+01:00'],
    ['report_id' => 1, 'user_id' => 3, 'body' => 'Díky, už je to v pořádku.', 'created_at' => '2026-11-21T17:02:00+01:00'],
    ['report_id' => 2, 'user_id' => 2, 'body' => 'Tabule měla vypadlé napájení, technik ji restartoval.', 'created_at' => '2026-11-22T07:30:00+01:00'],
    ['report_id' => 3, 'user_id' => 2, 'body' => 'Automat karty bere, chyba byla na straně banky. Když se to bude opakovat, napište nám čas platby.', 'created_at' => '2026-11-23T09:05:00+01:00'],
    ['report_id' => 4, 'user_id' => 2, 'body' => 'Servis výtahu je na cestě.', 'created_at' => '2026-11-23T16:00:00+01:00'],
    ['report_id' => 4, 'user_id' => 2, 'body' => 'Výtah opět jezdí.', 'created_at' => '2026-11-23T19:45:00+01:00'],
    ['report_id' => 6, 'user_id' => 2, 'body' => 'Zimní jízdní řády se tisknou, vyvěsíme je do konce týdne.', 'created_at' => '2026-11-25T09:10:00+01:00'],
    ['report_id' => 8, 'user_id' => 2, 'body' => 'Objednali jsme výměnu zářivky.', 'created_at' => '2026-11-27T08:20:00+01:00'],
    ['report_id' => 8, 'user_id' => 4, 'body' => 'Pořád je tam tma.', 'created_at' => '2026-11-28T18:05:00+01:00'],
    ['report_id' => 11, 'user_id' => 2, 'body' => 'Automat zkusíme restartovat na dálku, když to nepomůže, pojede technik.', 'created_at' => '2026-11-29T12:00:00+01:00'],
    ['report_id' => 12, 'user_id' => 2, 'body' => 'Plakáty nejsou závada zastávky, předali jsme to úklidové firmě.', 'created_at' => '2026-11-30T09:30:00+01:00'],
    ['report_id' => 13, 'user_id' => 2, 'body' => 'Zábranu jsme nahlásili správci tratě.', 'created_at' => '2026-12-01T08:45:00+01:00'],
    ['report_id' => 15, 'user_id' => 2, 'body' => 'Obě lampy jsou opravené.', 'created_at' => '2026-12-03T10:10:00+01:00'],
    ['report_id' => 17, 'user_id' => 2, 'body' => 'Panel je provizorně zajištěný, výměnu jsme objednali.', 'created_at' => '2026-12-04T13:00:00+01:00'],
    ['report_id' => 17, 'user_id' => 1, 'body' => 'Po výměně prosím doplnit, kdy to bylo hotové.', 'created_at' => '2026-12-05T09:00:00+01:00'],
    ['report_id' => 19, 'user_id' => 2, 'body' => 'Došel papír, doplněno.', 'created_at' => '2026-12-06T09:30:00+01:00'],
    ['report_id' => 21, 'user_id' => 2, 'body' => 'Výtah čeká na náhradní díl.', 'created_at' => '2026-12-08T08:00:00+01:00'],
    ['report_id' => 22, 'user_id' => 2, 'body' => 'Nejde o závadu. Návrh na další lavičky jsme předali oddělení vybavení zastávek.', 'created_at' => '2026-12-08T15:00:00+01:00'],
    ['report_id' => 24, 'user_id' => 2, 'body' => 'Výlukové jízdní řády vyvěsíme dnes odpoledne.', 'created_at' => '2026-12-10T08:30:00+01:00'],
    ['report_id' => 26, 'user_id' => 2, 'body' => 'Tabule ztratila spojení se serverem, řeší to dodavatel.', 'created_at' => '2026-12-12T07:50:00+01:00'],
    ['report_id' => 28, 'user_id' => 2, 'body' => 'Dvojí platbu řeší zákaznické centrum, obraťte se prosím na ně.', 'created_at' => '2026-12-13T14:00:00+01:00'],
    ['report_id' => 6, 'user_id' => 6, 'body' => 'Nový jízdní řád je vytištěný, vyvěsím ho zítra ráno.', 'created_at' => '2026-11-26T15:20:00+01:00'],
    ['report_id' => 8, 'user_id' => 7, 'body' => 'Zářivka objednaná, výměna v pondělí.', 'created_at' => '2026-11-28T10:00:00+01:00'],
    ['report_id' => 17, 'user_id' => 6, 'body' => 'Panel jsem zajistil páskou, nový dorazí do týdne.', 'created_at' => '2026-12-04T16:30:00+01:00'],
    ['report_id' => 21, 'user_id' => 7, 'body' => 'Náhradní díl je na skladě, montáž zítra.', 'created_at' => '2026-12-09T09:15:00+01:00'],
];

foreach($comments as $comment) {
    Comment::new($comment)->save();
}
