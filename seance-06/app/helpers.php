<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return 'text-bg-' . (ETATS[$etat] ?? 'secondary');
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function lien_actif(string $lien): bool
{
    $chemin = rtrim((string) parse_url(Flight::request()->url, PHP_URL_PATH), '/') ?: '/';
    return $lien === '/' ? $chemin === '/' : str_starts_with($chemin, $lien);
}

function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message): void
{
    Flight::render('erreur', ['code' => $code, 'message' => $message], 'contenu');
    Flight::halt($code, Flight::view()->fetch('layout', ['titre' => 'Erreur ' . $code]));
}
