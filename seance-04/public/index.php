<?php
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

session_start();

$routeur = new App\Core\Router(require RACINE . '/config/routes.php');
$routeur->repartir(new App\Core\Request());