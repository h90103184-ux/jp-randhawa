import L from 'leaflet';

export function initMap(el) {
    const point = [Number(el.dataset.lat), Number(el.dataset.lng)];
    const map = L.map(el, { scrollWheelZoom: false }).setView(point, Number(el.dataset.zoom || 14));

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    const marker = L.marker(point, {
        alt: el.dataset.label,
        icon: L.divIcon({
            className: 'map-pin',
            html: '<svg viewBox="-18 -52 36 52" width="36" height="52"><path d="M0 0C-7-14-17-21-17-34a17 17 0 0 1 34 0C17-21 7-14 0 0Z"/><path fill="#fff" d="M-8-33 0-41 8-33V-26H-8Z"/></svg>',
            iconSize: [36, 52],
            iconAnchor: [18, 52],
        }),
    }).addTo(map);

    if (el.dataset.price) marker.bindTooltip(el.dataset.price, { permanent: true, direction: 'top', offset: [0, -52], className: 'map-price' });
}
