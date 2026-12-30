<?php

namespace App\Core;

final class Request
{
    public function methode(): string
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }

    public function chemin(): string
    {
        $chemin = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return $this->nettoyer($_GET[$cle] ?? null);
    }

    public function post(string $cle): string
    {
        return $this->nettoyer($_POST[$cle] ?? null);
    }

    private function nettoyer(mixed $valeur): string
    {
        return is_string($valeur) ? trim($valeur) : '';
    }
}