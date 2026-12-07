// Panier dynamique : ajout, modification, suppression sans rechargement
const base = document.body.dataset.base || '';
const compteur = document.getElementById('compteur-panier');
const zoneMessage = document.getElementById('message-panier');

function majCompteur(nombre) {
    if (compteur) compteur.textContent = nombre;
}

function afficherMessage(texte, ok) {
    if (!zoneMessage) return;
    zoneMessage.textContent = texte;
    zoneMessage.className = 'message ' + (ok ? 'ok' : 'erreur');
}

function formaterPrix(montant) {
    return Number(montant).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }) + ' DT';
}

// Envoie une requête POST au serveur et renvoie la réponse JSON
async function envoyer(chemin, donnees) {
    const reponse = await fetch(base + chemin, {
        method: 'POST',
        body: new URLSearchParams(donnees),
        credentials: 'same-origin',
    });
    return reponse.json();
}

// Au chargement, on affiche le nombre d'articles déjà dans le panier
if (compteur && document.body.dataset.connecte === '1') {
    fetch(base + '/cart/compteur', { credentials: 'same-origin' })
        .then((r) => r.json())
        .then((d) => { if (d.ok) majCompteur(d.nombre); })
        .catch(() => {});
}

// Page produit : envoi du formulaire d'ajout au panier
const formulaire = document.getElementById('form-ajout');
if (formulaire) {
    formulaire.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (!formulaire.querySelector('input[name="taille"]:checked')) {
            afficherMessage('Choisissez une taille.', false);
            return;
        }

        const bouton = formulaire.querySelector('button[type="submit"]');
        bouton.disabled = true;

        try {
            const reponse = await fetch(formulaire.action, {
                method: 'POST',
                body: new FormData(formulaire),
                credentials: 'same-origin',
            });
            const donnees = await reponse.json();

            afficherMessage(donnees.message || '', donnees.ok);
            if (donnees.ok) majCompteur(donnees.nombre);
        } catch (erreur) {
            afficherMessage('Erreur de connexion au serveur.', false);
        } finally {
            bouton.disabled = false;
        }
    });
}

// Page panier : modification des quantités et suppression
const listePanier = document.getElementById('liste-panier');
const totalPanier = document.getElementById('total-panier');
const panierContenu = document.getElementById('panier-contenu');
const panierVide = document.getElementById('panier-vide');

function majTotal(d) {
    majCompteur(d.nombre);
    if (totalPanier) totalPanier.textContent = formaterPrix(d.total);
}

// Si la dernière ligne a disparu, on affiche le message « panier vide »
function verifierVide() {
    if (listePanier && !listePanier.querySelector('.ligne-panier')) {
        if (panierContenu) panierContenu.hidden = true;
        if (panierVide) panierVide.hidden = false;
    }
}

if (listePanier) {
    // Changement de quantité
    listePanier.addEventListener('change', async (e) => {
        if (!e.target.classList.contains('qte-panier')) return;

        const ligne = e.target.closest('.ligne-panier');
        let quantite = parseInt(e.target.value, 10);
        if (isNaN(quantite) || quantite < 0) quantite = 0;

        try {
            const d = await envoyer('/cart/modifier', { id: ligne.dataset.id, quantite });

            if (!d.ok) {
                // Refus (stock insuffisant) : on remet l'ancienne quantité
                afficherMessage(d.message, false);
                e.target.value = ligne.dataset.quantite;
                return;
            }

            if (quantite === 0) {
                ligne.remove();
                verifierVide();
            } else {
                ligne.dataset.quantite = quantite;
                e.target.value = quantite;
                ligne.querySelector('.sous-total').textContent =
                    formaterPrix(Number(ligne.dataset.prix) * quantite);
            }

            afficherMessage('Panier mis à jour.', true);
            majTotal(d);
        } catch (erreur) {
            afficherMessage('Erreur de connexion au serveur.', false);
        }
    });

    // Bouton « Supprimer »
    listePanier.addEventListener('click', async (e) => {
        const bouton = e.target.closest('.supprimer-ligne');
        if (!bouton) return;

        const ligne = bouton.closest('.ligne-panier');

        try {
            const d = await envoyer('/cart/supprimer', { id: ligne.dataset.id });
            if (d.ok) {
                ligne.remove();
                verifierVide();
                afficherMessage('Article supprimé.', true);
                majTotal(d);
            }
        } catch (erreur) {
            afficherMessage('Erreur de connexion au serveur.', false);
        }
    });
}