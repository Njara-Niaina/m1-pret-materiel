<?php

namespace App\Core;

final class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;
        $methodesAutorisees = [];

        foreach ($this->routes as [$methode, $motif, $destination]) {
            $captures = [];
            if (preg_match($motif, $requete->chemin(), $captures) !== 1) {
                continue;
            }

            $cheminConnu = true;
            $methodesAutorisees[] = $methode;
            if ($methode !== $requete->methode()) {
                continue;
            }

            [$classe, $action] = $destination;
            $controleur = new $classe($requete);
            array_shift($captures);
            $parametres = array_map('intval', $captures);
            $controleur->$action(...$parametres);
            return;
        }

        $controleur = new Controller($requete);
        if ($cheminConnu) {
            header('Allow: ' . implode(', ', array_unique($methodesAutorisees)));
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }

        $controleur->erreur(404, 'Page introuvable.');
    }
}