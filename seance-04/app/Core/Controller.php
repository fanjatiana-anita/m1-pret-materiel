<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        extract($donnees);
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
}
