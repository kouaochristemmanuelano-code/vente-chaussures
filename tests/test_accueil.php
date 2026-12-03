<?php
// tests/test_accueil.php : 4 tests de l'API produits (Sandrica)
// Lancer : php tests/test_accueil.php
define('MODE_TEST', true);
require __DIR__ . '/../public/api/produits.php';

$echecs = 0;
function verifier(string $nom, bool $condition): void
{
    global $echecs;
    echo ($condition ? "OK     " : "ECHEC  ") . $nom . "\n";
    if (!$condition) {
        $echecs++;
    }
}

// 1. Filtre par marque : tous les produits renvoyés sont de la marque demandée
[$code, $d] = traiter_requete('GET', ['marque' => 'Nike']);
$toutesNike = count($d['produits']) > 0;
foreach ($d['produits'] as $p) {
    $toutesNike = $toutesNike && $p['marque'] === 'Nike';
}
verifier('filtre par marque', $code === 200 && $toutesNike);

// 2. Filtre par prix : aucun produit au-dessus du prix max
[$code, $d] = traiter_requete('GET', ['prix_max' => '40000']);
$toutsOk = count($d['produits']) > 0;
foreach ($d['produits'] as $p) {
    $toutsOk = $toutsOk && $p['prix'] <= 40000;
}
verifier('filtre par prix', $code === 200 && $toutsOk);

// 3. Recherche sans résultat : liste vide mais code 200
[$code, $d] = traiter_requete('GET', ['q' => 'zzzzintrouvable']);
verifier('recherche sans résultat', $code === 200 && $d['produits'] === []);

// 4. id inexistant : 404
[$code] = traiter_requete('GET', ['id' => '9999']);
verifier('id inexistant', $code === 404);

exit($echecs > 0 ? 1 : 0);