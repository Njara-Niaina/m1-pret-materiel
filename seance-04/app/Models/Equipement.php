<?php

namespace App\Models;

use App\Core\Database;

final class Equipement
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
            'SELECT * FROM equipements
             WHERE designation LIKE :recherche OR reference LIKE :recherche
             ORDER BY reference'
        );
        $stmt->execute([':recherche' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        return Database::connexion()
            ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() === 1;
    }

    public static function nombreParEtat(): array
    {
        $lignes = Database::connexion()
            ->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')
            ->fetchAll();

        $comptes = [];
        foreach ($lignes as $ligne) {
            $comptes[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $comptes;
    }
}