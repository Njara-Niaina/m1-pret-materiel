<?php

declare(strict_types=1);

$fichierTemporaire = tempnam(sys_get_temp_dir(), 'pret-tests-');
if ($fichierTemporaire === false) {
    fwrite(STDERR, "Impossible de créer la base de test temporaire.\n");
    exit(1);
}

define('DB_FILE', $fichierTemporaire);
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

$nombreTests = 0;
$nombreEchecs = 0;

function verifier(bool $condition, string $message): void
{
    global $nombreTests, $nombreEchecs;
    $nombreTests++;
    if ($condition) {
        echo "OK - $message\n";
        return;
    }

    $nombreEchecs++;
    echo "ÉCHEC - $message\n";
}

try {
    $pdo = App\Core\Database::connexion();
    $schema = file_get_contents(RACINE . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }
    $pdo->exec($schema);

    verifier(count(App\Models\Equipement::tous()) === 4, 'tous() retourne tous les équipements');
    verifier(count(App\Models\Equipement::tous('PC-014')) === 1, 'tous() filtre la recherche');

    $existant = App\Models\Equipement::trouver(1);
    verifier(is_array($existant) && $existant['reference'] === 'VP-001', 'trouver() retourne un équipement existant');
    verifier(App\Models\Equipement::trouver(999) === false, 'trouver() retourne false pour un identifiant inconnu');

    $disponibles = App\Models\Equipement::disponibles();
    verifier(count($disponibles) === 2, 'disponibles() retourne les équipements libres');
    $comptesParEtat = App\Models\Equipement::nombreParEtat();
    verifier(
        count($comptesParEtat) === 3
            && ($comptesParEtat['Disponible'] ?? 0) === 2
            && ($comptesParEtat['Prêté'] ?? 0) === 1
            && ($comptesParEtat['En panne'] ?? 0) === 1,
        'nombreParEtat() compte les équipements par état'
    );

    $valeursValides = [
        'emprunteur' => 'Test emprunteur',
        'email' => 'test@example.com',
        'equipement' => '3',
        'date_sortie' => '2026-12-01',
        'date_retour' => '2026-12-15',
        'remarques' => 'Test automatisé',
    ];
    verifier(App\Models\Pret::valider($valeursValides) === [], 'valider() accepte un prêt valide de 14 jours');

    $emailInvalide = $valeursValides;
    $emailInvalide['email'] = 'adresse-invalide';
    verifier(
        in_array("L'adresse e-mail n'est pas valide.", App\Models\Pret::valider($emailInvalide), true),
        'valider() rejette un e-mail invalide'
    );

    $equipementIndisponible = $valeursValides;
    $equipementIndisponible['equipement'] = '2';
    verifier(
        in_array('Choisissez un équipement disponible.', App\Models\Pret::valider($equipementIndisponible), true),
        'valider() rejette un équipement déjà prêté'
    );

    $dureeExcessive = $valeursValides;
    $dureeExcessive['date_retour'] = '2026-12-16';
    verifier(
        in_array('Un prêt ne peut pas dépasser 14 jours.', App\Models\Pret::valider($dureeExcessive), true),
        'valider() rejette un prêt de plus de 14 jours'
    );

    $idPret = App\Models\Pret::enregistrer($valeursValides);
    verifier($idPret > 0 && !App\Models\Equipement::estDisponible(3), 'enregistrer() crée le prêt et marque l’équipement prêté');
    verifier(count(App\Models\Pret::deEquipement(3)) === 1, 'deEquipement() retrouve le prêt enregistré');
    verifier(App\Models\Pret::rendre($idPret) === 3 && App\Models\Equipement::estDisponible(3), 'rendre() clôt le prêt et libère l’équipement');
    verifier(App\Models\Pret::rendre($idPret) === false, 'rendre() refuse un prêt déjà rendu');
} catch (Throwable $exception) {
    $nombreEchecs++;
    fwrite(STDERR, 'Erreur pendant les tests : ' . $exception->getMessage() . "\n");
} finally {
    unset($pdo);
    App\Core\Database::fermer();
    foreach ([$fichierTemporaire, $fichierTemporaire . '-journal', $fichierTemporaire . '-wal', $fichierTemporaire . '-shm'] as $fichier) {
        if (is_file($fichier) && !unlink($fichier)) {
            $nombreEchecs++;
            fwrite(STDERR, "Impossible de supprimer le fichier temporaire : $fichier\n");
        }
    }
}

echo "$nombreTests vérifications ; $nombreEchecs échec(s).\n";
exit($nombreEchecs === 0 ? 0 : 1);