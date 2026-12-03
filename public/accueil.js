// accueil.js : comportement de la page Accueil (Sandrica)

const grille = document.getElementById('grille');
const message = document.getElementById('message');
const champRecherche = document.getElementById('recherche');
const champMarque = document.getElementById('filtre-marque');
const champPrix = document.getElementById('filtre-prix');
const compteur = document.getElementById('compteur-panier');

// ---------- Panier (localStorage, clé "panier") : [{id, taille, quantite}] ----------
function lirePanier() {
  try {
    return JSON.parse(localStorage.getItem('panier')) || [];
  } catch (e) {
    return [];
  }
}

function majCompteur() {
  // Le compteur = somme des quantités
  const total = lirePanier().reduce((somme, ligne) => somme + ligne.quantite, 0);
  compteur.textContent = total;
}

function ajouterAuPanier(id, taille) {
  const panier = lirePanier();
  // Si le même produit et la même taille sont déjà là, on augmente la quantité
  const ligne = panier.find((l) => l.id === id && l.taille === taille);
  if (ligne) {
    ligne.quantite += 1;
  } else {
    panier.push({ id: id, taille: taille, quantite: 1 });
  }
  localStorage.setItem('panier', JSON.stringify(panier));
  majCompteur();
}

// ---------- Affichage des cartes ----------
function creerCarte(p) {
  const carte = document.createElement('article');
  carte.className = 'accueil-carte';

  const img = document.createElement('img');
  img.src = p.image;
  img.alt = 'Chaussure ' + p.nom + ' de la marque ' + p.marque; // texte alternatif

  const titre = document.createElement('h3');
  titre.textContent = p.nom; // textContent : pas d'injection de HTML

  const marque = document.createElement('p');
  marque.className = 'accueil-marque';
  marque.textContent = p.marque;

  const prix = document.createElement('p');
  prix.className = 'accueil-prix';
  prix.textContent = p.prix.toLocaleString('fr-FR') + ' FCFA';

  // Choix de la taille
  const selectTaille = document.createElement('select');
  selectTaille.setAttribute('aria-label', 'Taille de ' + p.nom);
  p.tailles.forEach((t) => {
    const option = document.createElement('option');
    option.value = t;
    option.textContent = 'Taille ' + t;
    selectTaille.appendChild(option);
  });

  const bouton = document.createElement('button');
  bouton.textContent = 'Ajouter au panier';
  bouton.addEventListener('click', () => {
    ajouterAuPanier(p.id, Number(selectTaille.value));
    message.textContent = p.nom + ' ajouté au panier.';
  });

  carte.append(img, titre, marque, prix, selectTaille, bouton);
  return carte;
}

function afficherProduits(produits) {
  grille.innerHTML = '';
  produits.forEach((p) => grille.appendChild(creerCarte(p)));
  message.textContent = produits.length === 0 ? 'Aucun produit trouvé.' : '';
}

// Remplit le filtre des marques (une seule fois)
function remplirMarques(marques) {
  if (champMarque.options.length > 1) return;
  marques.forEach((m) => {
    const option = document.createElement('option');
    option.value = m;
    option.textContent = m;
    champMarque.appendChild(option);
  });
}

// ---------- Appel de l'API ----------
async function chargerProduits() {
  // URLSearchParams encode proprement les paramètres
  const params = new URLSearchParams();
  if (champMarque.value) params.set('marque', champMarque.value);
  if (champPrix.value) params.set('prix_max', champPrix.value);
  if (champRecherche.value.trim()) params.set('q', champRecherche.value.trim());

  try {
    const reponse = await fetch('api/produits.php?' + params.toString());
    const donnees = await reponse.json();
    if (!reponse.ok) {
      message.textContent = donnees.erreur || 'Erreur.';
      return;
    }
    remplirMarques(donnees.marques);
    afficherProduits(donnees.produits);
  } catch (e) {
    message.textContent = 'Impossible de charger les produits.';
  }
}

// À chaque changement de filtre ou de recherche, on recharge
champRecherche.addEventListener('input', chargerProduits);
champMarque.addEventListener('change', chargerProduits);
champPrix.addEventListener('input', chargerProduits);

// Au chargement de la page
majCompteur();
chargerProduits();