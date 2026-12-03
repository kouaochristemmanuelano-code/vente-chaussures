// Page Commande : lit le panier (localStorage "panier") et affiche le total
let panier = [];
let produits = {};   // id -> produit (pour afficher le nom et le prix)
const lignes = document.getElementById('lignes');
const erreur = document.getElementById('erreur');

// Lit le panier dans le navigateur (tableau vide si absent ou abîmé)
function lirePanier() {
  try { return JSON.parse(localStorage.getItem('panier')) || []; } catch (e) { return []; }
}

// Affiche les lignes et le total (le vrai total sera recalculé par le serveur)
function afficher() {
  lignes.innerHTML = '';
  let total = 0;
  panier.forEach((l) => {
    const p = produits[l.id];
    if (!p) return;
    total += p.prix * l.quantite;
    const tr = document.createElement('tr');
    [p.nom, l.taille, p.prix.toLocaleString('fr-FR') + ' FCFA', l.quantite].forEach(t => {
      const td = document.createElement('td');
      td.textContent = t;
      tr.appendChild(td);
    });
    lignes.appendChild(tr);
  });
  document.getElementById('total').textContent = total.toLocaleString('fr-FR');
}

// Démarrage : on charge les produits puis on affiche le panier
(async function () {
  panier = lirePanier();
  try {
    const data = await (await fetch('api/produits.php')).json();
    data.produits.forEach(p => { produits[p.id] = p; });
  } catch (e) { erreur.textContent = 'Impossible de charger les produits.'; }
  afficher();
})();