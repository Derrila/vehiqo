// Graphique : une barre par état des documents
const graphique = document.getElementById('graphique');

const valides = Number(graphique.dataset.valides);
const bientot = Number(graphique.dataset.bientot);
const expires = Number(graphique.dataset.expires);
const total = valides + bientot + expires;

function dessinerBarre(id, nombre) {
    let largeur = 0;
    if (total > 0) {
        largeur = nombre / total * 100;
    }
    document.getElementById(id).style.width = largeur + '%';
}

dessinerBarre('barreValides', valides);
dessinerBarre('barreBientot', bientot);
dessinerBarre('barreExpires', expires);
