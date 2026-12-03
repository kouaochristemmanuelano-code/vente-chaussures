<?php
// Petit outil commun : verifier(condition, nom du test). Code de sortie 1 si un test échoue.
$GLOBALS['echecs'] = 0;
function verifier(bool $condition, string $nom): void {
    echo ($condition ? "  OK  " : "  ECHEC  ") . $nom . "\n";
    if (!$condition) $GLOBALS['echecs']++;
}
function terminer(): void { exit($GLOBALS['echecs'] > 0 ? 1 : 0); }
