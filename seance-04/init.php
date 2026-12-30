<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/autoload.php';

if (!is_dir(dirname(DB_FILE))) {
    if (!mkdir(dirname(DB_FILE), 0775, true) && !is_dir(dirname(DB_FILE))) {
        throw new RuntimeException('Impossible de créer le dossier de données.');
    }
}

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    throw new RuntimeException('Impossible de lire schema.sql.');
}

$pdo = App\Core\Database::connexion();
$pdo->exec($schema);

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
