<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connexion()
                ->query('SELECT * FROM equipements ORDER BY reference')
                ->fetchAll();
        }

        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'
        );
        $stmt->execute([':q' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        return Database::connexion()
            ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public static function decompte(): array
    {
        return Database::connexion()
            ->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
