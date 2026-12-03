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

// Ce bloc ne s'exécute que si le fichier est appelé par le navigateur (pas par les tests)
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    header('Content-Type: application/json; charset=utf-8');
    session_start();
    $methode = $_SERVER['REQUEST_METHOD'];
    if ($methode === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $d = is_array($d) ? $d : [];
        // Charge les produits (marche que le fichier fasse "return [...]" ou "$produits = [...]")
        $retour = require __DIR__ . '/../../src/produits.php';
        if (is_array($retour)) { $produits = $retour; }
        $erreurs = valider_commande($d);
        $total = calculer_total(is_array($d['lignes'] ?? null) ? $d['lignes'] : [], $produits);
        if ($total === null) $erreurs[] = 'Panier vide ou invalide';
        if ($erreurs) { http_response_code(400); echo json_encode(['erreurs' => $erreurs], JSON_UNESCAPED_UNICODE); exit; }
        $numero = generer_numero();
        // On nettoie le texte (htmlspecialchars) et on garde la commande dans la session
        $_SESSION['commandes'][$numero] = [
            'numero' => $numero,
            'nom' => htmlspecialchars(trim($d['nom']), ENT_QUOTES, 'UTF-8'),
            'adresse' => htmlspecialchars(trim($d['adresse']), ENT_QUOTES, 'UTF-8'),
            'total' => $total,
        ];
        http_response_code(201);
        echo json_encode($_SESSION['commandes'][$numero], JSON_UNESCAPED_UNICODE);
    } elseif ($methode === 'GET') {
        $numero = (string)($_GET['numero'] ?? '');
        if (isset($_SESSION['commandes'][$numero])) echo json_encode($_SESSION['commandes'][$numero], JSON_UNESCAPED_UNICODE);
        else { http_response_code(404); echo json_encode(['erreur' => 'Commande introuvable']); }
    } else { http_response_code(405); echo json_encode(['erreur' => 'Méthode non autorisée']); }
}