<?php
// Tests de la page Connexion
require_once __DIR__ . '/../outil.php';
require_once __DIR__ . '/../public/api/connexion.php';
$comptes = comptes_demo();
verifier(inscrire('Awa', 'awa@mail.ci', 'motdepasse1', $comptes) === true, 'inscription valide');
verifier(inscrire('Autre', 'AWA@mail.ci', 'motdepasse2', $comptes) === false, 'e-mail en double refusé');
verifier(verifier_connexion('awa@mail.ci', 'motdepasse1', $comptes) !== null, 'bon mot de passe accepté');

terminer();

