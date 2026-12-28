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

function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function lien_actif(string $lien): bool
{
    $chemin = chemin_courant();
    return $lien === '/' ? $chemin === '/' : str_starts_with($chemin, $lien);
}
