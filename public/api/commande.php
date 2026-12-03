<?php
// API de la page Commande (Judicael). La commande est gardée dans $_SESSION seulement.

// Recalcule le total côté serveur à partir des produits. Renvoie null si le panier est invalide.
function calculer_total(array $lignes, array $produits): ?int {
    if (count($lignes) === 0) return null; // panier vide
    $index = array_column($produits, null, 'id');
    $total = 0;
    foreach ($lignes as $l) {
        $id = (int)($l['id'] ?? 0);
        $quantite = (int)($l['quantite'] ?? 0);
        $taille = (int)($l['taille'] ?? 0);
        if (!isset($index[$id]) || $quantite < 1 || $quantite > 20) return null; // inconnu ou quantité invalide
        if (!in_array($taille, $index[$id]['tailles'], true)) return null;
        $total += $index[$id]['prix'] * $quantite;
    }
    return $total;
}

// Génère un numéro de commande, ex. CMD-20261203-4821
function generer_numero(): string {
    return 'CMD-' . date('Ymd') . '-' . random_int(1000, 9999);
}

// Valide les champs du formulaire ; renvoie la liste des erreurs.
function valider_commande(array $d): array {
    $e = [];
    if (trim((string)($d['nom'] ?? '')) === '') $e[] = 'Nom obligatoire';
    if (!preg_match('/^[0-9 +]{8,15}$/', (string)($d['telephone'] ?? ''))) $e[] = 'Téléphone invalide';
    if (trim((string)($d['adresse'] ?? '')) === '') $e[] = 'Adresse obligatoire';
    if (!in_array($d['paiement'] ?? '', ['mobile_money', 'livraison'], true)) $e[] = 'Mode de paiement invalide';
    return $e;
}