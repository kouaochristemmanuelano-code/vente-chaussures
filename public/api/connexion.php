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
