<?php
// Tests de la page Infos (3 tests)
require __DIR__ . '/outil.php';
require __DIR__ . '/../public/api/infos.php';
verifier(valider_contact(['nom'=>'Awa','email'=>'awa@mail.ci','message'=>'Bonjour']) === [], 'message valide accepté');
verifier(valider_contact(['nom'=>'Awa','email'=>'pas-un-email','message'=>'Bonjour']) !== [], 'e-mail invalide refusé');
verifier(valider_contact(['nom'=>'Awa','email'=>'awa@mail.ci','message'=>'   ']) !== [], 'message vide refusé');
terminer();
