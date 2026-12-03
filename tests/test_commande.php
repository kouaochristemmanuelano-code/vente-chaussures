<?php
// Tests de la page Commande (4 tests)
require __DIR__ . '/outil.php';
require __DIR__ . '/../public/api/commande.php';
$retour = require __DIR__ . '/../src/produits.php';
if (is_array($retour)) { $produits = $retour; }  // si le fichier fait "return [...]"

// On prend les deux premiers produits de la liste et leur première taille disponible
$p1 = $produits[0];
$p2 = $produits[1];
$lignes = [
    ['id' => $p1['id'], 'taille' => $p1['tailles'][0], 'quantite' => 2],
    ['id' => $p2['id'], 'taille' => $p2['tailles'][0], 'quantite' => 1],
];
$attendu = $p1['prix'] * 2 + $p2['prix'];

verifier(calculer_total($lignes, $produits) === $attendu, 'total correct');
verifier(calculer_total([], $produits) === null, 'panier vide refusé');
verifier(calculer_total([['id' => $p1['id'], 'taille' => $p1['tailles'][0], 'quantite' => -2]], $produits) === null, 'quantité négative refusée');
verifier(preg_match('/^CMD-\d{8}-\d{4}$/', generer_numero()) === 1, 'numéro de commande généré');
terminer();