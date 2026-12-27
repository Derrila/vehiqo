const byId = id => document.getElementById(id);
let lastKm = 0;
let partIndex = 0;

function updateTotal() {
    let sum = Number(byId('labor').value) || 0;
    document.querySelectorAll('.part-price').forEach(input => {
        sum += Number(input.value) || 0;
    });
    byId('total').textContent = `${sum.toFixed(2)} DH`;
}

function updateKmWarning() {
    const value = Number(byId('km').value);
    byId('kmWarning').textContent = value > 0 && lastKm > 0 && value < lastKm
        ? `Attention : inférieur au dernier kilométrage (${lastKm} km). L’anomalie sera conservée.`
        : '';
}

byId('matricule').addEventListener('change', async event => {
    const plate = event.target.value.trim();
    lastKm = 0;
    if (!plate) return updateKmWarning();

    try {
        const response = await fetch(`/api/last-km?matricule=${encodeURIComponent(plate)}`, {
            headers: { Accept: 'application/json' },
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Véhicule introuvable.');
        lastKm = Number(result.km) || 0;
        updateKmWarning();
    } catch (error) {
        byId('kmWarning').textContent = error.message;
    }
});

byId('km').addEventListener('input', updateKmWarning);
byId('labor').addEventListener('input', updateTotal);

byId('addPart').addEventListener('click', () => {
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 align-items-center';

    const nameCell = document.createElement('div');
    nameCell.className = 'col';
    const name = document.createElement('input');
    name.className = 'form-control';
    name.name = `parts[${partIndex}][nom]`;
    name.placeholder = 'Nom de la pièce';
    name.required = true;
    nameCell.append(name);

    const priceCell = document.createElement('div');
    priceCell.className = 'col';
    const price = document.createElement('input');
    price.className = 'form-control part-price';
    price.name = `parts[${partIndex}][prix]`;
    price.type = 'number';
    price.min = '0';
    price.step = '0.01';
    price.placeholder = 'Prix en DH';
    price.required = true;
    price.addEventListener('input', updateTotal);
    priceCell.append(price);

    const actionCell = document.createElement('div');
    actionCell.className = 'col-auto';
    const remove = document.createElement('button');
    remove.className = 'btn btn-outline-secondary';
    remove.type = 'button';
    remove.textContent = 'Retirer';
    remove.addEventListener('click', () => {
        row.remove();
        updateTotal();
    });
    actionCell.append(remove);

    row.append(nameCell, priceCell, actionCell);
    byId('parts').append(row);
    partIndex += 1;
});

updateTotal();
