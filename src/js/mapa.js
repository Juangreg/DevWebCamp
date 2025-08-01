document.addEventListener('DOMContentLoaded', () => {
    const mapa = document.querySelector('#mapa');
 
    if (mapa) {
        const lat = 18.471779;
        const lng = -69.912108;
        const zoom = 16;
 
        const map = L.map('mapa').setView([lat, lng], zoom);
 
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
 
        L.marker([lat, lng]).addTo(map)
            .bindPopup(`
                <h2 class="mapa__heading">DevWebCamp</h2>
                <p class="mapa__texto">Centro de Convenciones de Santo Domingo</p>
            `)
            .openPopup();
    }
});