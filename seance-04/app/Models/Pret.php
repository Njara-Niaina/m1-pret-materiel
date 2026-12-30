<?php

namespace App\Models;

use App\Core\Database;
use DateTimeImmutable;
use RuntimeException;
use Throwable;

final class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];
        $emprunteur = is_string($valeurs['emprunteur'] ?? null) ? trim($valeurs['emprunteur']) : '';
        $email = is_string($valeurs['email'] ?? null) ? trim($valeurs['email']) : '';
        $sortie = is_string($valeurs['date_sortie'] ?? null) ? trim($valeurs['date_sortie']) : '';
        $retour = is_string($valeurs['date_retour'] ?? null) ? trim($valeurs['date_retour']) : '';
        $equipementId = filter_var(
            $valeurs['equipement'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        $dateSortie = self::date($sortie);
        $dateRetour = self::date($retour);
        if ($dateSortie === null) {
            $erreurs[] = 'La date de sortie est obligatoire ou invalide.';
        }
        if ($dateRetour === null) {
            $erreurs[] = 'La date de retour prévue est obligatoire ou invalide.';
        }
        if ($dateSortie !== null && $dateRetour !== null) {
            if ($dateRetour < $dateSortie) {
                $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
            } elseif ($dateSortie->diff($dateRetour)->days > 14) {
                $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
            }
        }

        if ($equipementId === false || !Equipement::estDisponible($equipementId)) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): int
    {
        $erreurs = self::valider($valeurs);
        if ($erreurs !== []) {
            throw new RuntimeException(implode(' ', $erreurs));
        }

        $pdo = Database::connexion();
        $equipementId = (int) $valeurs['equipement'];
        $pdo->beginTransaction();

        try {
            $maj = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );
            $maj->execute([':id' => $equipementId]);
            if ($maj->rowCount() !== 1) {
                throw new RuntimeException('Équipement indisponible.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets
                 (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
            );
            $stmt->execute([
                ':equipement' => $equipementId,
                ':emprunteur' => trim((string) $valeurs['emprunteur']),
                ':email' => trim((string) $valeurs['email']),
                ':sortie' => $valeurs['date_sortie'],
                ':retour' => $valeurs['date_retour'],
                ':remarques' => is_string($valeurs['remarques'] ?? null) ? trim($valeurs['remarques']) : '',
            ]);

            $idPret = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $idPret;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function rendre(int $id): int|false
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'SELECT equipement_id FROM prets
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $stmt->execute([':id' => $id]);
            $equipementId = $stmt->fetchColumn();
            if ($equipementId === false) {
                $pdo->rollBack();
                return false;
            }

            $majPret = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :date
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $majPret->execute([':date' => date('Y-m-d'), ':id' => $id]);
            if ($majPret->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $majEquipement = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id"
            );
            $majEquipement->execute([':id' => $equipementId]);
            $pdo->commit();
            return (int) $equipementId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private static function date(string $valeur): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);
        return $date !== false && $date->format('Y-m-d') === $valeur ? $date : null;
    }
}