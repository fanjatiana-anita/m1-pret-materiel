<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT p.*, e.reference, e.designation,
                    CAST(julianday(:aujourdhui) - julianday(p.date_retour_prevue) AS INTEGER) AS jours_retard
             FROM prets p
             JOIN equipements e ON e.id = p.equipement_id
             WHERE p.date_retour_effective IS NULL AND p.date_retour_prevue < :aujourdhui
             ORDER BY p.date_retour_prevue'
        );
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
        } elseif ((new \DateTime($valeurs['date_sortie']))->diff(new \DateTime($valeurs['date_retour']))->days > 14) {
            $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                ':equipement_id'      => $valeurs['equipement'],
                ':emprunteur'         => $valeurs['emprunteur'],
                ':email'              => $valeurs['email'],
                ':date_sortie'        => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques'          => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => $valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function rendre(int $id): void
    {
        $pret = self::trouver($id);
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :aujourdhui WHERE id = :id');
            $stmt->execute([':aujourdhui' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $stmt->execute([':id' => $pret['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
}
