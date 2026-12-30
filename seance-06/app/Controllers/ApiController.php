<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class ApiController
{
    public function equipements(): void
    {
        Flight::json(Equipement::tous(), 200, true, 'utf-8', JSON_UNESCAPED_UNICODE);
    }

    public function equipement(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            Flight::json(['erreur' => 'Équipement introuvable.', 'id' => $id], 404, true, 'utf-8', JSON_UNESCAPED_UNICODE);
            return;
        }

        $equipement['prets'] = Pret::deEquipement($id);
        Flight::json($equipement, 200, true, 'utf-8', JSON_UNESCAPED_UNICODE);
    }
}
