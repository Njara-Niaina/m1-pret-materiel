<?php

namespace App\Controllers;

use App\Core\Controller;

final class AccueilController extends Controller
{
    public function index(): void
    {
        $this->vue('accueil', [], 'Accueil');
    }
}