import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Bundlers break Leaflet's automatic icon path detection.
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

/**
 * Renders every `[data-map]` element. With `data-map-picker`, clicking the
 * map moves the marker and fills `[data-map-latitude]`/`[data-map-longitude]`
 * inside the same form.
 */
export function initMaps() {
    document.querySelectorAll('[data-map]').forEach((element) => {
        const position = [Number(element.dataset.latitude), Number(element.dataset.longitude)];
        const map = L.map(element).setView(position, Number(element.dataset.zoom ?? 17));

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(map);

        const marker = L.marker(position).addTo(map);

        if (element.hasAttribute('data-map-picker')) {
            const form = element.closest('form');

            map.on('click', ({ latlng }) => {
                marker.setLatLng(latlng);
                form.querySelector('[data-map-latitude]').value = latlng.lat.toFixed(7);
                form.querySelector('[data-map-longitude]').value = latlng.lng.toFixed(7);
            });
        }
    });
}
