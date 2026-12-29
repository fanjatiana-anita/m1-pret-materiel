<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) (Flight::request()->query->etat ?? ''));
        if (!array_key_exists($etat, ETATS)) {
            $etat = '';
        }

        afficher('liste', [
            'equipements' => Equipement::tous($q, $etat),
            'q'           => $q,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
