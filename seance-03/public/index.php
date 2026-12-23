<?php
header('Content-Type: text/plain; charset=UTF-8');

echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/helpers.php';
echo 'Chemin propre : ' . chemin_courant() . "\n";
