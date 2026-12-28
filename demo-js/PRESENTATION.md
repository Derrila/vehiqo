# Présenter la démonstration JavaScript

Cette page est autonome : ouvrir `index.html` dans un navigateur. Elle n'appelle ni Laravel, ni PHP, ni serveur, ni base de données. Les informations de démonstration sont gardées dans le `localStorage` du navigateur.

## Présentation courte

« Pour la partie JavaScript, j'ai fait une démonstration front-end indépendante de Laravel. Elle permet de gérer des documents de véhicule depuis le navigateur. JavaScript sélectionne les éléments HTML avec le DOM, écoute les événements du formulaire et des boutons, vérifie les saisies, puis met à jour l'affichage sans recharger la page. »

« Le formulaire peut ajouter ou modifier un document. La liste est générée dynamiquement depuis un tableau d'objets. On peut chercher, filtrer par état, supprimer et voir les statistiques recalculées. Les dates servent à classer les documents comme valides, à surveiller ou expirés. Les données sont enregistrées dans localStorage et restent disponibles après actualisation. »

## Expliquer les notions dans `app.js`

1. **DOM** — `document.querySelector(...)` récupère les champs, boutons et zones HTML. `textContent`, `innerHTML` et `classList` changent ce que la page affiche.
2. **Événements** — `addEventListener('submit', ...)` réagit à l'envoi du formulaire. `input`, `change` et `click` réagissent à la recherche, au fichier, au filtre et aux boutons.
3. **Formulaire** — `preventDefault()` évite que le navigateur recharge la page. `reportValidity()` vérifie les champs obligatoires; le code JavaScript contrôle aussi le type et la taille du fichier.
4. **Tableau et objets** — `documents` est un tableau; chaque document est un objet. `filter()` recherche les résultats, `map()` met à jour un document et `find()` retrouve un document par son identifiant.
5. **Fonctions** — Chaque fonction a un rôle précis : déterminer l'état, afficher la liste, enregistrer les données ou réinitialiser le formulaire.
6. **localStorage et JSON** — `JSON.stringify()` transforme le tableau en texte pour l'enregistrer; `JSON.parse()` le reconstruit quand la page s'ouvre.

## Déroulé de la démonstration

1. Ajouter un document, puis montrer le nouveau compteur et la nouvelle carte.
2. Rechercher par nom ou immatriculation et changer le filtre d'état.
3. Cliquer sur « Modifier », changer une valeur, puis enregistrer.
4. Choisir un fichier non accepté ou trop grand pour montrer la validation côté navigateur.
5. Actualiser la page pour montrer que les données sont conservées; « Réinitialiser la démo » remet les trois exemples.

## Précision à donner si on pose une question sur les fichiers

Dans cette démonstration, le navigateur vérifie le type et la taille du fichier, mais le fichier lui-même n'est pas téléversé. Seul son nom est conservé. Dans une application réelle, le serveur doit refaire la validation et enregistrer le fichier.
