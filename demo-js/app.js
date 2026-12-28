// JavaScript de la démonstration Vehiqo : DOM, événements et formulaire.

const stockage = 'vehiqo-documents-demo';
const formulaire = document.querySelector('#document-form');
const liste = document.querySelector('#document-list');
const recherche = document.querySelector('#search');
const filtre = document.querySelector('#status-filter');
const champFichier = document.querySelector('#file');

function exemples() {
    const dansQuelquesJours = (jours) => {
        const date = new Date();
        date.setDate(date.getDate() + jours);
        return date.toISOString().slice(0, 10);
    };

    return [
        { id: 1, nom: 'Assurance annuelle', plaque: '12345-A-6', type: 'Assurance', date: dansQuelquesJours(90) },
        { id: 2, nom: 'Visite technique', plaque: '67890-B-7', type: 'Visite technique', date: dansQuelquesJours(12) },
        { id: 3, nom: 'Vignette', plaque: '24680-C-8', type: 'Vignette', date: dansQuelquesJours(-5) }
    ];
}

let documents = JSON.parse(localStorage.getItem(stockage)) || exemples();

function sauvegarder() {
    localStorage.setItem(stockage, JSON.stringify(documents));
}

function texteSecurise(texte) {
    return String(texte).replace(/[&<>"']/g, (caractere) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    })[caractere]);
}

function joursRestants(dateTexte) {
    const aujourdHui = new Date();
    const expiration = new Date(`${dateTexte}T00:00:00`);
    aujourdHui.setHours(0, 0, 0, 0);
    expiration.setHours(0, 0, 0, 0);
    return Math.ceil((expiration - aujourdHui) / (1000 * 60 * 60 * 24));
}

function etatDocument(document) {
    const jours = joursRestants(document.date);
    if (jours < 0) return { nom: 'Expiré', classe: 'expired' };
    if (jours <= 30) return { nom: 'À surveiller', classe: 'soon' };
    return { nom: 'Valide', classe: 'valid' };
}

function afficherDocuments() {
    const mot = recherche.value.toLowerCase();
    const resultats = documents
        .filter((doc) => `${doc.nom} ${doc.plaque}`.toLowerCase().includes(mot))
        .filter((doc) => filtre.value === 'all' || etatDocument(doc).classe === filtre.value);

    liste.innerHTML = resultats.map((doc) => {
        const etat = etatDocument(doc);
        return `<article class="document-card">
            <div class="doc-icon">${texteSecurise(doc.type[0])}</div>
            <div class="doc-main">
                <div class="doc-title">${texteSecurise(doc.nom)}</div>
                <div class="doc-meta">${texteSecurise(doc.type)} · ${texteSecurise(doc.plaque)} · ${doc.date}</div>
            </div>
            <div class="doc-side">
                <span class="badge ${etat.classe}">${etat.nom}</span>
                <div class="card-actions">
                    <button class="icon-button" data-action="edit" data-id="${doc.id}">Modifier</button>
                    <button class="icon-button delete" data-action="delete" data-id="${doc.id}">Supprimer</button>
                </div>
            </div>
        </article>`;
    }).join('');

    document.querySelector('#empty-state').classList.toggle('hidden', resultats.length > 0);
    document.querySelector('#result-count').textContent = `${resultats.length} document(s)`;
    document.querySelector('#stat-total').textContent = documents.length;
    document.querySelector('#stat-valid').textContent = documents.filter((doc) => etatDocument(doc).classe === 'valid').length;
    document.querySelector('#stat-soon').textContent = documents.filter((doc) => etatDocument(doc).classe === 'soon').length;
    document.querySelector('#stat-expired').textContent = documents.filter((doc) => etatDocument(doc).classe === 'expired').length;
}

function afficherMessage(texte, erreur = false) {
    const zone = document.querySelector('#notice');
    zone.textContent = texte;
    zone.classList.toggle('error', erreur);
}

formulaire.addEventListener('submit', (event) => {
    event.preventDefault(); // On garde la page ouverte et on traite le formulaire en JavaScript.
    if (!formulaire.reportValidity()) return;

    const fichier = champFichier.files[0];
    const typesAcceptes = ['application/pdf', 'image/jpeg', 'image/png'];
    if (fichier && (!typesAcceptes.includes(fichier.type) || fichier.size > 2 * 1024 * 1024)) {
        document.querySelector('#file-error').textContent = 'Choisissez PDF, JPG ou PNG de 2 Mo maximum.';
        return;
    }

    const id = document.querySelector('#document-id').value;
    const ancien = documents.find((doc) => String(doc.id) === id);
    const nouveau = {
        id: id || Date.now(),
        nom: document.querySelector('#title').value.trim(),
        plaque: document.querySelector('#registration').value.trim().toUpperCase(),
        type: document.querySelector('#category').value,
        date: document.querySelector('#expiry').value,
        fichier: fichier ? fichier.name : (ancien?.fichier || '')
    };

    if (id) {
        documents = documents.map((doc) => String(doc.id) === id ? nouveau : doc);
        afficherMessage('Document modifié.');
    } else {
        documents.push(nouveau);
        afficherMessage('Document ajouté.');
    }

    sauvegarder();
    formulaire.reset();
    document.querySelector('#document-id').value = '';
    document.querySelector('#form-heading').textContent = 'Ajouter un document';
    document.querySelector('#submit-button').textContent = 'Ajouter le document';
    document.querySelector('#cancel-edit').classList.add('hidden');
    document.querySelector('#file-error').textContent = '';
    afficherDocuments();
});

// Un seul écouteur gère les boutons de toutes les cartes, même celles créées après.
liste.addEventListener('click', (event) => {
    const bouton = event.target.closest('button[data-action]');
    if (!bouton) return;

    const id = bouton.dataset.id;
    const choisi = documents.find((doc) => String(doc.id) === id);
    if (!choisi) return;

    if (bouton.dataset.action === 'delete') {
        documents = documents.filter((doc) => String(doc.id) !== id);
        sauvegarder();
        afficherDocuments();
        afficherMessage('Document supprimé.');
    } else {
        document.querySelector('#document-id').value = choisi.id;
        document.querySelector('#title').value = choisi.nom;
        document.querySelector('#registration').value = choisi.plaque;
        document.querySelector('#category').value = choisi.type;
        document.querySelector('#expiry').value = choisi.date;
        document.querySelector('#form-heading').textContent = 'Modifier le document';
        document.querySelector('#submit-button').textContent = 'Enregistrer';
        document.querySelector('#cancel-edit').classList.remove('hidden');
        document.querySelector('#title').focus();
    }
});

recherche.addEventListener('input', afficherDocuments);
filtre.addEventListener('change', afficherDocuments);

document.querySelector('#cancel-edit').addEventListener('click', () => {
    formulaire.reset();
    document.querySelector('#document-id').value = '';
    document.querySelector('#form-heading').textContent = 'Ajouter un document';
    document.querySelector('#submit-button').textContent = 'Ajouter le document';
    document.querySelector('#cancel-edit').classList.add('hidden');
});

document.querySelector('#reset-demo').addEventListener('click', () => {
    documents = exemples();
    sauvegarder();
    afficherDocuments();
});

sauvegarder();
afficherDocuments();
