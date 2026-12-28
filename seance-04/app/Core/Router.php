<?php
function motif(string $route): string
{
    $regex = preg_replace('#\{[a-z_]+\}#', '(\d+)', $route);
    return '#^' . $regex . '$#';
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $route, $action]) {
        if (preg_match(motif($route), $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}