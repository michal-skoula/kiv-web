const element = document.getElementById('map');
const search = document.getElementById('search');
const results = document.getElementById('results');
// twig puts the stops into `data-stops` with |json_encode, so there's no extra request for them.
const stops = JSON.parse(element.dataset.stops);
const routes = JSON.parse(element.dataset.routes);

// starts where the URL says, or on central Prague when there's nothing there.
const map = L.map(element, { zoomControl: false }).setView(
    [parseFloat(element.dataset.lat) || 50.0806, parseFloat(element.dataset.lon) || 14.4280],
    parseInt(element.dataset.zoom) || 13,
);

L.control.zoom({ position: 'bottomleft' }).addTo(map);
// the tiles are vector data, so MapLibre draws them and Leaflet does everything else (pins, zoom, clicks).
L.maplibreGL({
    style: 'https://tiles.openfreemap.org/styles/positron',
    attribution: '<a href="https://openfreemap.org">OpenFreeMap</a> &copy; <a href="https://www.openmaptiles.org/">OpenMapTiles</a>, data &copy; přispěvatelé <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(map);

/**
 * Where the map is right now, plus the search text. Same keys MapController reads back.
 */
function mapState() {
    const center = map.getCenter();
    const state = { lat: center.lat.toFixed(5), lon: center.lng.toFixed(5), z: map.getZoom() };
    if (search.value.trim() !== '') {
        state.q = search.value.trim();
    }
    return state;
}

/**
 * Writes the map state into the URL without reloading, so going back to `/` lands on the same spot.
 */
function rememberState() {
    history.replaceState(null, '', '/?' + new URLSearchParams(mapState()));
    updateReportLink();
}

const panel = document.getElementById('stop-panel');
const reportLink = document.getElementById('stop-report');
let selectedStop = null;

/**
 * Points "Nahlásit závadu" at the selected stop, carrying the map state so the form can link back.
 */
function updateReportLink() {
    if (selectedStop) {
        reportLink.href = '/issues/create?' + new URLSearchParams({ stop: selectedStop.id, ...mapState() });
    }
}

/**
 * Fills the stop panel and opens it. Everything goes in through `textContent`, never as HTML.
 */
function openPanel(stop) {
    selectedStop = stop;

    const image = document.getElementById('stop-image');
    image.hidden = stop.image === null;
    image.src = stop.image ?? '';
    image.alt = stop.name;

    document.getElementById('stop-name').textContent = stop.name;
    document.getElementById('stop-info').textContent = stop.info ?? '';
    const badges = document.getElementById('stop-routes');
    badges.replaceChildren();
    for (const route of stop.routes) {
        const badge = document.createElement('span');
        badge.className = 'inline-block min-w-8 rounded px-1.5 py-0.5 text-center text-sm font-bold text-white';
        badge.style.backgroundColor = '#' + route.color;
        badge.textContent = route.short_name;
        badges.append(badge);
    }

    document.getElementById('stop-open').textContent = stop.reports.length === 0
        ? 'Žádné otevřené závady.'
        : 'Otevřené závady: ' + stop.reports.length;

    const list = document.getElementById('stop-reports');
    list.replaceChildren();
    for (const report of stop.reports) {
        const item = document.createElement('li');
        item.className = 'border-t border-neutral-300 py-2';

        const meta = document.createElement('div');
        meta.className = 'flex flex-wrap items-center gap-2 text-sm text-neutral-600';

        const chip = document.createElement('span');
        chip.className = 'chip chip-' + report.status;
        chip.textContent = report.statusLabel;

        const category = document.createElement('span');
        category.textContent = report.category + ' · ' + report.date;

        meta.append(chip, category);

        const description = document.createElement('p');
        description.className = 'text-sm';
        description.textContent = report.description;

        item.append(meta, description);
        list.append(item);
    }

    updateReportLink();
    panel.showPopover();
}

// closing it with the × forgets the stop, so the report link stops updating.
panel.addEventListener('toggle', (event) => {
    if (event.newState === 'closed') {
        selectedStop = null;
    }
});

// one pin per stop, filled in when it has open issues.
// stop ids from the server turn into coordinates here, so a line is just its stops joined in order.
const stopsById = new Map();
for (const stop of stops) {
    stopsById.set(stop.id, stop);
}

// lines get their own pane under the pins (pins are in `overlayPane`, z-index 400), so toggling them back on doesn't cover the pins.
map.createPane('lines');
map.getPane('lines').style.zIndex = 350;
const lines = L.layerGroup().addTo(map);
for (const route of routes) {
    const points = [];
    for (const stopId of route.stops) {
        const stop = stopsById.get(stopId);
        points.push([stop.lat, stop.lon]);
    }

    L.polyline(points, { pane: 'lines', color: '#' + route.color, weight: 5, opacity: 0.8 }).addTo(lines);
}

document.getElementById('show-lines').addEventListener('change', (event) => {
    if (event.target.checked) {
        lines.addTo(map);
    } else {
        lines.remove();
    }
});

for (const stop of stops) {
    L.circleMarker([stop.lat, stop.lon], {
        radius: stop.reports.length > 0 ? 9 : 7,
        color: '#222',
        weight: 2,
        fillColor: stop.reports.length > 0 ? '#222' : '#fff',
        fillOpacity: 1,
    }).addTo(map).on('click', () => openPanel(stop));
}

/**
 * Lowercase without diacritics, so typing `andel` finds `Anděl`.
 */
function normalize(text) {
    return text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();
}

/**
 * Rebuilds the dropdown under the search box from the stops matching what's typed.
 *
 * todo: move to an AJAX call with a throttle for the full station list.
 *       with the top X commonly looked up on preload.
 */
function showResults() {
    const query = normalize(search.value.trim());
    results.replaceChildren();

    if (query === '') {
        results.classList.add('hidden');
        return;
    }

    const matches = stops.filter((stop) => normalize(stop.name).includes(query));
    if (matches.length === 0) {
        const empty = document.createElement('li');
        empty.className = 'px-3 py-2 text-neutral-600';
        empty.textContent = 'Žádná zastávka neodpovídá.';
        results.append(empty);
    }

    for (const stop of matches) {
        const item = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'block min-h-11 w-full px-3 py-2 text-left hover:bg-neutral-100';
        button.textContent = stop.name;
        button.addEventListener('click', () => {
            results.classList.add('hidden');
            map.setView([stop.lat, stop.lon], 17);
            openPanel(stop);
        });
        item.append(button);
        results.append(item);
    }

    results.classList.remove('hidden');
}

search.addEventListener('input', () => {
    showResults();
    rememberState();
});

// enter picks the first result instead of reloading the page.
search.form.addEventListener('submit', (event) => {
    event.preventDefault();
    results.querySelector('button')?.click();
});

map.on('moveend', rememberState);
