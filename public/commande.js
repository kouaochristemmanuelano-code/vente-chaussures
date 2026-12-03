// Page Commande : lit le panier (localStorage "panier") et affiche le total
let panier = [];
let produits = {};   // id -> produit (pour afficher le nom et le prix)
const lignes = document.getElementById('lignes');
const erreur = document.getElementById('erreur');

// Lit le panier dans le navigateur (tableau vide si absent ou abîmé)
function lirePanier() {
  try { return JSON.parse(localStorage.getItem('panier')) || []; } catch (e) { return []; }
}

// Enregistre le panier dans le navigateur puis rafraîchit l'affichage
function sauver() { localStorage.setItem('panier', JSON.stringify(panier)); afficher(); }

// Affiche les lignes et le total (le vrai total est recalculé par le serveur)
function afficher() {
  lignes.innerHTML = '';
  let total = 0;
  panier.forEach((l, i) => {
    const p = produits[l.id];
    if (!p) return;
    total += p.prix * l.quantite;
    const tr = document.createElement('tr');
    [p.nom, l.taille, p.prix.toLocaleString('fr-FR') + ' FCFA'].forEach(t => {
      const td = document.createElement('td');
      td.textContent = t;
      tr.appendChild(td);
    });
    // Colonne quantité : un champ qu'on peut modifier (entre 1 et 20)
    const tdQ = document.createElement('td');
    const champ = document.createElement('input');
    champ.type = 'number'; champ.min = 1; champ.max = 20; champ.value = l.quantite;
    champ.addEventListener('change', () => {
      l.quantite = Math.max(1, Math.min(20, parseInt(champ.value) || 1));
      sauver();
    });
    tdQ.appendChild(champ); tr.appendChild(tdQ);
    // Colonne suppression
    const tdS = document.createElement('td');
    const sup = document.createElement('button');
    sup.textContent = 'Supprimer';
    sup.addEventListener('click', () => { panier.splice(i, 1); sauver(); });
    tdS.appendChild(sup); tr.appendChild(tdS);
    lignes.appendChild(tr);
  });
  document.getElementById('total').textContent = total.toLocaleString('fr-FR');
}
// Envoi du formulaire
document.getElementById('formulaire').addEventListener('submit', async (ev) => {
  ev.preventDefault();
  erreur.textContent = '';
  const f = ev.target;
  // Validation côté client : les champs vides passent en rouge
  let ok = true;
  ['nom', 'telephone', 'adresse'].forEach(n => {
    const vide = f[n].value.trim() === '';
    f[n].classList.toggle('commande-invalide', vide);
    if (vide) ok = false;
  });
  if (panier.length === 0) { erreur.textContent = 'Votre panier est vide.'; ok = false; }
  if (!ok) return;
  const commande = { nom: f.nom.value, telephone: f.telephone.value, adresse: f.adresse.value, paiement: f.paiement.value, lignes: panier };
  try {
    const r = await fetch('api/commande.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(commande)
    });
    const data = await r.json();
    if (r.status === 201) {
      // Succès : on affiche le numéro puis on vide le panier
      document.getElementById('confirmation').textContent = 'Commande enregistrée. Numéro : ' + data.numero;
      localStorage.removeItem('panier'); panier = []; afficher(); f.reset();
    } else {
      erreur.textContent = (data.erreurs || [data.erreur]).join(' - ');
    }
  } catch (e) { erreur.textContent = 'Erreur de connexion au serveur.'; }
});
// Démarrage : on charge les produits puis on affiche le panier
(async function () {
  panier = lirePanier();
  try {
    const data = await (await fetch('api/produits.php')).json();
    data.produits.forEach(p => { produits[p.id] = p; });
  } catch (e) { erreur.textContent = 'Impossible de charger les produits.'; }
  afficher();
})();