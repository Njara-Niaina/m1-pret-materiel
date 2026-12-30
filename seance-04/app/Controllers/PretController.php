<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use PDOException;
use RuntimeException;
use Throwable;

final class PretController extends Controller
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
        $this->afficherFormulaire($valeurs, []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];
        $erreurs = Pret::valider($valeurs);

        if ($erreurs !== []) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        try {
            Pret::enregistrer($valeurs);
            $_SESSION['message'] = 'Prêt enregistré.';
            $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $this->erreur(500, "Le prêt n'a pas pu être enregistré.");
        } catch (RuntimeException $exception) {
            $this->afficherFormulaire($valeurs, [$exception->getMessage()]);
        }
    }

    public function retour(int $id): void
    {
        try {
            $equipementId = Pret::rendre($id);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $this->erreur(500, "Le retour n'a pas pu être enregistré.");
            return;
        }

        if ($equipementId === false) {
            $this->erreur(404, 'Prêt en cours introuvable.');
            return;
        }

        $_SESSION['message'] = 'Retour enregistré.';
        $this->rediriger('/equipements/' . $equipementId);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue(
            'formulaire',
            [
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
                'disponibles' => Equipement::disponibles(),
            ],
            'Nouveau prêt'
        );
    }
}