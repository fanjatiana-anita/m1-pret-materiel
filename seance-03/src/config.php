<?php
const RACINE = __DIR__ . '/..';
const DB_FILE = RACINE . '/data/pret.sqlite';
const NOM_APPLICATION = 'Prêt de matériel';
const ETATS = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
];
