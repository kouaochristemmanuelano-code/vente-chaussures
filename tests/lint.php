<?php
// Vérifie la syntaxe (php -l) de tous les fichiers PHP du dépôt.
$erreurs = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/..', FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if ($f->getExtension() !== 'php' || strpos($f->getPathname(), DIRECTORY_SEPARATOR . '.git') !== false) continue;
    $sortie = [];
    exec('php -l ' . escapeshellarg($f->getPathname()) . ' 2>&1', $sortie, $code);
    if ($code !== 0) { echo implode("\n", $sortie) . "\n"; $erreurs++; }
}
echo $erreurs === 0 ? "Lint OK\n" : "$erreurs fichier(s) en erreur\n";
exit($erreurs === 0 ? 0 : 1); // 1 = échec pour la CI
