<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $etat = $this->requete->get('etat');
        if (!array_key_exists($etat, ETATS)) {
            $etat = '';
        }

        $this->vue('liste', [
            'equipements' => Equipement::tous($q, $etat),
            'q'           => $q,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
