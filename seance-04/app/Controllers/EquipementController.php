<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

final class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $this->vue(
            'liste',
            [
                'equipements' => Equipement::tous($recherche),
                'q' => $recherche,
            ],
            'Équipements'
        );
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }

        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        $this->vue(
            'detail',
            [
                'equipement' => $equipement,
                'prets' => Pret::deEquipement($id),
                'message' => is_string($message) ? $message : null,
            ],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }

    public function ancienneListe(): void
    {
        $this->rediriger('/equipements', 301);
    }

    public function ancienDetail(): void
    {
        $id = filter_var(
            $this->requete->get('id'),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $this->rediriger($id !== false ? '/equipements/' . $id : '/equipements', 301);
    }
}