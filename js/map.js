// Library coordinates
const libraryLocation = [37.9838, 23.7275];

// Initialize map
const map = L.map('map').setView(libraryLocation, 15);

// Load OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Add library marker
L.marker(libraryLocation)
    .addTo(map)
    .bindPopup("Δημοτική Βιβλιοθήκη<br>Ενδεικτική τοποθεσία", {
    maxWidth: 180
})
    .openPopup();