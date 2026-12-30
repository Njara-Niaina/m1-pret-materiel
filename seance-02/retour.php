<?php
require __DIR__ . '/inc/db.php';
date_default_timezone_set('Indian/Antananarivo');

// N'accepter que POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pdo = connecter();
$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);

// Le prêt doit exister et être en cours
$req = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$req->execute([(int) $pretId]);
$equipementId = $req->fetchColumn();

if ($equipementId === false) {
    http_response_code(404);
    exit('Prêt en cours introuvable');
}

$pdo->beginTransaction();
try {
    $req = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
    $req->execute([date('Y-m-d'), $pretId]);

    if ($req->rowCount() !== 1) {
        throw new RuntimeException('Retour déjà enregistré');
    }

    $req = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $req->execute([$equipementId]);

    $pdo->commit();
} catch (Exception $ex) {
    $pdo->rollBack();
    error_log($ex->getMessage());
    http_response_code(500);
    exit("Le retour n'a pas pu être enregistré");
}

header('Location: detail.php?id=' . (int) $equipementId);
exit;