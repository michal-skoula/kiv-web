const latInput = document.getElementById('lat');
const lonInput = document.getElementById('lon');

// starts on the stop when editing, otherwise on central Prague.
const startLat = parseFloat(latInput.value) || 50.0806;
const startLon = parseFloat(lonInput.value) || 14.4280;
const hasPosition = latInput.value !== '' && lonInput.value !== '';

const picker = L.map('picker').setView([startLat, startLon], hasPosition ? 16 : 12);
L.maplibreGL({
    style: 'https://tiles.openfreemap.org/styles/positron',
    attribution: '<a href="https://openfreemap.org">OpenFreeMap</a> &copy; <a href="https://www.openmaptiles.org/">OpenMapTiles</a>, data &copy; přispěvatelé <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(picker);

const pin = L.circleMarker([startLat, startLon], {
    radius: 10,
    color: '#ffffff',
    weight: 3,
    fillColor: '#1d2bd8',
    fillOpacity: 1,
});

if (hasPosition) {
    pin.addTo(picker);
}

/**
 * Moves the pin and fills both inputs, rounded to 6 decimals like the GTFS feed.
 */
function place(lat, lon) {
    latInput.value = lat.toFixed(6);
    lonInput.value = lon.toFixed(6);
    pin.setLatLng([lat, lon]).addTo(picker);
}

picker.on('click', (event) => place(event.latlng.lat, event.latlng.lng));

/**
 * Typing coordinates by hand moves the pin too, once both are numbers.
 */
function followInputs() {
    const lat = parseFloat(latInput.value);
    const lon = parseFloat(lonInput.value);
    if (!isNaN(lat) && !isNaN(lon)) {
        pin.setLatLng([lat, lon]).addTo(picker);
        picker.panTo([lat, lon]);
    }
}

latInput.addEventListener('change', followInputs);
lonInput.addEventListener('change', followInputs);
