<?php
// API de la page Connexion (Annick). Pas de base : un compte démo + les comptes de la session.

// Compte de démonstration : e-mail demo@sneakerci.ci / mot de passe demo1234 (stocké haché, jamais en clair)
function comptes_demo(): array {
    return ['demo@sneakerci.ci' => ['nom' => 'Démo', 'hash' => '$2y$12$1CNoU808H8oy8LpFv.9dn.8xdJhoqlvbWoFqKf3ly6.38By52pifC']];
}

// Cherche un compte par e-mail dans la démo + la session.
function trouver_compte(string $email, array $comptes): ?array {
    return $comptes[strtolower(trim($email))] ?? null;
}

// Inscrit un compte (mot de passe haché). Renvoie false si l'e-mail existe déjà.
function inscrire(string $nom, string $email, string $mdp, array &$comptes): bool {
    $email = strtolower(trim($email));
    if (trouver_compte($email, $comptes) !== null) return false;
    $comptes[$email] = ['nom' => trim($nom), 'hash' => password_hash($mdp, PASSWORD_DEFAULT)];
    return true;
}

// Vérifie e-mail + mot de passe avec password_verify. Renvoie le compte ou null.
function verifier_connexion(string $email, string $mdp, array $comptes): ?array {
    $compte = trouver_compte($email, $comptes);
    return ($compte !== null && password_verify($mdp, $compte['hash'])) ? $compte : null;
}


if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    header('Content-Type: application/json; charset=utf-8');
    session_start();
    $methode = $_SERVER['REQUEST_METHOD'];
    $comptes = comptes_demo() + ($_SESSION['comptes'] ?? []);
    if ($methode === 'GET') {
        echo json_encode(['connecte' => isset($_SESSION['nom']), 'nom' => $_SESSION['nom'] ?? null], JSON_UNESCAPED_UNICODE);
    } elseif ($methode === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $d = is_array($d) ? $d : [];
        $action = $d['action'] ?? '';
        $email = (string)($d['email'] ?? ''); $mdp = (string)($d['mdp'] ?? '');
        if ($action === 'inscription') {
            $nom = trim((string)($d['nom'] ?? ''));
            if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 8 || $mdp !== ($d['confirmation'] ?? null)) {
                http_response_code(400); echo json_encode(['erreur' => 'Données invalides']);
            } elseif (!inscrire($nom, $email, $mdp, $comptes)) {
                http_response_code(400); echo json_encode(['erreur' => 'Cet e-mail existe déjà']);
            } else {
                $_SESSION['comptes'] = array_diff_key($comptes, comptes_demo()); // on garde seulement les comptes créés
                http_response_code(201); echo json_encode(['message' => 'Compte créé, vous pouvez vous connecter']);
            }
        } elseif ($action === 'connexion') {
            $compte = verifier_connexion($email, $mdp, $comptes);
            if ($compte === null) { http_response_code(401); echo json_encode(['erreur' => 'E-mail ou mot de passe incorrect']); } // même message dans les deux cas
            else { session_regenerate_id(true); $_SESSION['nom'] = $compte['nom']; echo json_encode(['message' => 'Connecté', 'nom' => $compte['nom']], JSON_UNESCAPED_UNICODE); }
        } elseif ($action === 'deconnexion') {
            session_destroy(); echo json_encode(['message' => 'Déconnecté']);
        } else { http_response_code(400); echo json_encode(['erreur' => 'Action inconnue']); }
    } else { http_response_code(405); echo json_encode(['erreur' => 'Méthode non autorisée']); }
}

