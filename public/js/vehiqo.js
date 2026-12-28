// Ouvrir / fermer le menu sur mobile
document.getElementById('menuToggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar-dark').classList.toggle('open');
});

// Filtre les véhicules de démonstration sans requête réseau ni base de données.
const vehicleSearch = document.getElementById('vehicleSearch');
const vehicleRows = [...document.querySelectorAll('[data-vehicle-row]')];
const vehicleCount = document.getElementById('vehicleCount');
const noVehicleResults = document.getElementById('vehicleNoResults');

// Classe les relevés d'exemple selon l'écart entre deux kilométrages.
vehicleRows.forEach(row => {
    const currentKm = Number(row.dataset.kmCurrent);
    const previousKm = Number(row.dataset.kmPrevious);
    const decrease = previousKm - currentKm;
    const badge = row.querySelector('[data-km-badge]');
    const label = row.querySelector('.badge-label');

    if (!badge || !label) return;

    if (decrease <= 0) {
        badge.classList.add('badge-healthy');
        label.textContent = 'À jour';
    } else if (decrease <= 100) {
        badge.classList.add('badge-upcoming');
        label.textContent = `Écart de ${decrease} km`;
    } else {
        badge.classList.add('badge-alert');
        label.textContent = `Anomalie · ${decrease} km`;
    }
});

if (vehicleSearch && vehicleCount && noVehicleResults) {
    vehicleSearch.addEventListener('input', () => {
        const query = vehicleSearch.value.trim().toLocaleLowerCase('fr');
        let visibleCount = 0;

        vehicleRows.forEach(row => {
            const matches = row.dataset.search.toLocaleLowerCase('fr').includes(query);
            row.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        vehicleCount.textContent = `${visibleCount} véhicule${visibleCount === 1 ? '' : 's'} affiché${visibleCount === 1 ? '' : 's'}`;
        noVehicleResults.hidden = visibleCount !== 0;
    });
}