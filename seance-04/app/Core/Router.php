<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    private function motif(string $route): string
    {
        $regex = preg_replace('#\{[a-z_]+\}#', '(\d+)', $route);
        return '#^' . $regex . '$#';
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $route, $action]) {
            if (preg_match($this->motif($route), $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            [$classe, $methode] = $action;
            $controleur = new $classe($requete);
            $controleur->$methode(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
