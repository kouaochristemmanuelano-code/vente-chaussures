<?php
// Lance tous les fichiers tests/test_*.php ; code de sortie 1 si l'un échoue.
$echecs = 0;
foreach (glob(__DIR__ . '/test_*.php') as $fichier) {
    echo "--- " . basename($fichier) . "\n";
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($fichier), $code);
    if ($code !== 0) $echecs++;
}
echo $echecs === 0 ? "Tous les tests passent\n" : "$echecs fichier(s) de test en échec\n";
exit($echecs === 0 ? 0 : 1);
