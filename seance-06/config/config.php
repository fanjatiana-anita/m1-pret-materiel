<?php
const RACINE = __DIR__ . '/..';
if (!defined('DB_FILE')) {
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}
const NOM_APPLICATION = 'Prêt de matériel';
const ETATS = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
];
