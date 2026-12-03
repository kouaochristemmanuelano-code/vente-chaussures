<?php
// API de la page Infos (Chris). Tout est en tableaux PHP : ni base ni fichier de données.

// Valide le formulaire de contact ; renvoie la liste des erreurs (vide = valide).
function valider_contact(array $d): array {
    $erreurs = [];
    $nom = trim((string)($d['nom'] ?? ''));
    $email = trim((string)($d['email'] ?? ''));
    $message = trim((string)($d['message'] ?? ''));
    if ($nom === '' || mb_strlen($nom) > 80) $erreurs[] = 'Nom invalide';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $erreurs[] = 'E-mail invalide';
    if ($message === '' || mb_strlen($message) > 1000) $erreurs[] = 'Message invalide';
    return $erreurs;
}

// Ne s'exécute que si ce fichier est appelé par le serveur (pas quand un test l'inclut).
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    header('Content-Type: application/json; charset=utf-8');
    $methode = $_SERVER['REQUEST_METHOD'];
    if ($methode === 'GET') {
        echo json_encode([
            'boutique' => ['nom' => 'SneakerCI', 'adresse' => 'Cocody, Abidjan', 'horaires' => 'Lun-Sam 9h-19h', 'contact' => 'contact@sneakerci.example'],
            'faq' => [
                ['question' => 'Quels sont les délais de livraison ?', 'reponse' => '24 à 48 h à Abidjan.'],
                ['question' => 'Peut-on retourner un article ?', 'reponse' => 'Oui, sous 7 jours, non porté.'],
                ['question' => 'Quels paiements acceptez-vous ?', 'reponse' => 'Mobile Money ou paiement à la livraison.'],
            ],
            'equipe' => [
                ['nom' => 'Chris', 'role' => 'Lead, page Infos'], ['nom' => 'Judicael', 'role' => 'Page Commande'],
                ['nom' => 'Annick', 'role' => 'Page Connexion'], ['nom' => 'Sandrica', 'role' => 'Page Accueil'],
            ],
        ], JSON_UNESCAPED_UNICODE);
    } elseif ($methode === 'POST') {
        $donnees = json_decode(file_get_contents('php://input'), true);
        $erreurs = valider_contact(is_array($donnees) ? $donnees : []);
        if ($erreurs) { http_response_code(400); echo json_encode(['erreurs' => $erreurs], JSON_UNESCAPED_UNICODE); }
        else { // Nettoyage ; le message n'est pas stocké
            $nom = htmlspecialchars(trim($donnees['nom']), ENT_QUOTES, 'UTF-8');
            echo json_encode(['message' => "Merci $nom, votre message a bien été reçu."], JSON_UNESCAPED_UNICODE);
        }
    } else { http_response_code(405); echo json_encode(['erreur' => 'Méthode non autorisée']); }
}
