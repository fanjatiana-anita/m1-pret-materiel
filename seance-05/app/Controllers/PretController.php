<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'  => $this->requete->post('emprunteur'),
            'email'       => $this->requete->post('email'),
            'equipement'  => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques'   => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('/equipements/' . $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        Pret::rendre($id);
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
