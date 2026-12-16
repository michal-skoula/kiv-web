<?php

use App\Models\RouteStop;
use App\Models\Stop;
use App\Models\TransportRoute;

$lines = [
    'L991' => ['Želivského', 'Náměstí Míru', 'Muzeum', 'Můstek', 'Staroměstská', 'Dejvická'],
    'L992' => ['Smíchovské nádraží', 'Anděl', 'Karlovo náměstí', 'Národní třída', 'Můstek', 'Náměstí Republiky', 'Florenc', 'Palmovka'],
    'L993' => ['Nádraží Holešovice', 'Florenc', 'Hlavní nádraží', 'Muzeum', 'I. P. Pavlova', 'Vyšehrad'],
    'L22' => ['Pražský hrad', 'Malostranské náměstí', 'Národní třída', 'Karlovo náměstí', 'I. P. Pavlova', 'Náměstí Míru', 'Vršovické náměstí'],
    'L17' => ['Karlovo náměstí', 'Národní třída', 'Staroměstská', 'Nádraží Holešovice'],
    'L9' => ['Anděl', 'Národní třída', 'Hlavní nádraží'],
    'L2' => ['Staroměstská', 'Národní třída', 'Karlovo náměstí'],
];

foreach($lines as $gtfsId => $stopNames) {
    $route = TransportRoute::select(where: 'gtfs_id = ?', bindings: [$gtfsId])[0];

    foreach($stopNames as $i => $stopName) {
        $stop = Stop::select(where: 'name = ?', bindings: [$stopName])[0];

        RouteStop::new([
            'route_id' => $route->id,
            'stop_id' => $stop->id,
            'position' => $i + 1,
        ])->save();
    }
}
