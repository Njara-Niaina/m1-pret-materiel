
<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $req = $pdo->prepare(
        'SELECT * FROM equipements
         WHERE designation LIKE ? OR reference LIKE ?
         ORDER BY reference'
    );
    $req->execute(["%$q%", "%$q%"]);
    vue('liste', ['equipements' => $req->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $equipement = $req->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $req = $pdo->prepare(
        'SELECT * FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $req->execute([$id]);
    $prets = $req->fetchAll();

    vue(
        'detail',
        [
            'equipement' => $equipement,
            'prets' => $prets,
            'message' => $_SESSION['message'] ?? null,
        ],
        $equipement['reference'] . ' · ' . $equipement['designation']
    );
    unset($_SESSION['message']);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $valeurs = [
        'emprunteur' => '',
        'email' => '',
        'equipement' => (string) (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ];

    $disponibles = $pdo->query(
        "SELECT id, reference, designation
         FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'valeurs' => $valeurs,
        'erreurs' => [],
        'disponibles' => $disponibles,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $erreurs = [];
    $valeurs = [
        'emprunteur' => is_string($_POST['emprunteur'] ?? null) ? trim($_POST['emprunteur']) : '',
        'email' => is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '',
        'equipement' => is_string($_POST['equipement'] ?? null) ? trim($_POST['equipement']) : '',
        'date_sortie' => is_string($_POST['date_sortie'] ?? null) ? trim($_POST['date_sortie']) : '',
        'date_retour' => is_string($_POST['date_retour'] ?? null) ? trim($_POST['date_retour']) : '',
        'remarques' => is_string($_POST['remarques'] ?? null) ? trim($_POST['remarques']) : '',
    ];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $sortieOk = date_valide($valeurs['date_sortie']);
    $retourOk = date_valide($valeurs['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $equipementId = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($equipementId === false) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    } else {
        $req = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $req->execute([$equipementId]);
        if ((int) $req->fetchColumn() === 0) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }
    }

    if (empty($erreurs)) {
        $pdo->beginTransaction();
        try {
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([$equipementId]);
            if ($maj->rowCount() !== 1) {
                throw new RuntimeException('Équipement indisponible');
            }

            $ajout = $pdo->prepare(
                'INSERT INTO prets
                 (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajout->execute([
                $equipementId,
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'],
            ]);
            $pdo->commit();
            $_SESSION['message'] = 'Prêt enregistré.';
            rediriger('/equipements/' . $equipementId);
        } catch (Throwable $exception) {
            $pdo->rollBack();
            error_log($exception->getMessage());
            $erreurs[] = "Le prêt n'a pas pu être enregistré.";
        }
    }

    $disponibles = $pdo->query(
        "SELECT id, reference, designation
         FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();
    vue('formulaire', [
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
        'disponibles' => $disponibles,
    ], 'Nouveau prêt');
}

function action_retour(int $pretId): void
{
    $pdo = connecter();
    $req = $pdo->prepare(
        'SELECT equipement_id FROM prets
         WHERE id = ? AND date_retour_effective IS NULL'
    );
    $req->execute([$pretId]);
    $equipementId = $req->fetchColumn();

    if ($equipementId === false) {
        erreur(404, 'Prêt en cours introuvable.');
        return;
    }

    $pdo->beginTransaction();
    try {
        $req = $pdo->prepare(
            'UPDATE prets
             SET date_retour_effective = ?
             WHERE id = ? AND date_retour_effective IS NULL'
        );
        $req->execute([date('Y-m-d'), $pretId]);
        if ($req->rowCount() !== 1) {
            throw new RuntimeException('Retour déjà enregistré');
        }

        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $maj->execute([$equipementId]);
        $pdo->commit();
        $_SESSION['message'] = 'Retour enregistré.';
        rediriger('/equipements/' . (int) $equipementId);
    } catch (Throwable $exception) {
        $pdo->rollBack();
        error_log($exception->getMessage());
        erreur(500, "Le retour n'a pas pu être enregistré.");
    }
}

function action_ancienne_liste(): void
{
    rediriger('/equipements', 301);
}

function action_ancien_detail(): void
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    rediriger($id !== false ? '/equipements/' . $id : '/equipements', 301);
}
