<?php
// public/api/produits.php : API des produits (Sandrica, page Accueil)
// Aucune base de données : on lit le tableau PHP de src/produits.php.

// Charge le tableau de produits créé par Chris
function charger_produits(): array
{
    $resultat = require __DIR__ . '/../../src/produits.php';

    // Cas 1 : le fichier fait "return [...]"
    if (is_array($resultat)) {
        return $resultat;
    }

    // Cas 2 : le fichier met le tableau dans une variable ($produits ou $PRODUITS)
    if (isset($produits) && is_array($produits)) {
        return $produits;
    }
    if (isset($PRODUITS) && is_array($PRODUITS)) {
        return $PRODUITS;
    }

    return [];
}

// Renvoie la liste des marques, sans doublon, triées
function liste_marques(array $produits): array
{
    $marques = array_unique(array_column($produits, 'marque'));
    sort($marques);
    return array_values($marques);
}

// Filtre les produits selon la marque, le prix max et le mot recherché
function filtrer_produits(array $produits, string $marque, ?int $prixMax, string $q): array
{
    $resultat = [];
    foreach ($produits as $p) {
        if ($marque !== '' && strcasecmp($p['marque'], $marque) !== 0) {
            continue; // mauvaise marque
        }
        if ($prixMax !== null && $p['prix'] > $prixMax) {
            continue; // trop cher
        }
        if ($q !== '' && stripos($p['nom'] . ' ' . $p['marque'], $q) === false) {
            continue; // le mot recherché n'est pas trouvé
        }
        $resultat[] = $p;
    }
    return $resultat;
}

// Traite une requête et renvoie [code HTTP, données]. Facile à tester.
function traiter_requete(string $methode, array $get): array
{
    if ($methode !== 'GET') {
        return [405, ['erreur' => 'Méthode non autorisée']];
    }

    $produits = charger_produits();

    // GET ?id=3 : un seul produit
    if (isset($get['id'])) {
        if (!ctype_digit((string) $get['id'])) {
            return [400, ['erreur' => 'id invalide']];
        }
        foreach ($produits as $p) {
            if ($p['id'] === (int) $get['id']) {
                return [200, ['produit' => $p]];
            }
        }
        return [404, ['erreur' => 'Produit introuvable']];
    }

    // Validation et nettoyage des paramètres
    $marque = trim(strip_tags((string) ($get['marque'] ?? '')));
    $q = trim(strip_tags((string) ($get['q'] ?? '')));
    if (strlen($marque) > 50 || strlen($q) > 50) {
        return [400, ['erreur' => 'Paramètre trop long']];
    }

    $prixMax = null;
    if (isset($get['prix_max']) && $get['prix_max'] !== '') {
        if (!ctype_digit((string) $get['prix_max'])) {
            return [400, ['erreur' => 'prix_max doit être un nombre positif']];
        }
        $prixMax = (int) $get['prix_max'];
    }

    return [200, [
        'produits' => filtrer_produits($produits, $marque, $prixMax, $q),
        'marques' => liste_marques($produits),
    ]];
}

// Exécution normale (sauf pendant les tests)
if (!defined('MODE_TEST')) {
    header('Content-Type: application/json; charset=utf-8');
    [$code, $donnees] = traiter_requete($_SERVER['REQUEST_METHOD'], $_GET);
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
}