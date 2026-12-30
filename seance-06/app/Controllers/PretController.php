<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) (Flight::request()->query->equipement ?? 0),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;
        $valeurs = [
            'emprunteur'  => trim((string) ($donnees->emprunteur ?? '')),
            'email'       => trim((string) ($donnees->email ?? '')),
            'equipement'  => (int) ($donnees->equipement ?? 0),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour' => trim((string) ($donnees->date_retour ?? '')),
            'remarques'   => trim((string) ($donnees->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect(url('/equipements/' . $valeurs['equipement']));
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if (!$pret) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        Pret::rendre($id);
        Flight::redirect(url('/equipements/' . $pret['equipement_id']));
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = []): void
    {
        afficher('formulaire', [
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
