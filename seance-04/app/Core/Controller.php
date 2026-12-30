<?php

namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        \vue($gabarit, $donnees, $titre);
    }

    protected function rediriger(string $chemin, int $code = 302): void
    {
        \rediriger($chemin, $code);
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur');
    }
}