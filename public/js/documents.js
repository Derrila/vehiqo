// Vérifier le fichier avant l'envoi : type et taille
const champ = document.getElementById('fichier');
const erreur = document.getElementById('fileError');

champ.addEventListener('change', () => {
    const fichier = champ.files[0];
    erreur.textContent = '';
    if (!fichier) return;

    const types = ['application/pdf', 'image/jpeg', 'image/png'];

    if (!types.includes(fichier.type) || fichier.size > 2 * 1024 * 1024) {
        erreur.textContent = 'PDF, JPG ou PNG de 2 Mo maximum.';
        champ.value = '';
    }
});
