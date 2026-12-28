<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $etat = $_GET['etat'] ?? '';
    if (!array_key_exists($etat, ETATS)) {
        $etat = '';
    }

    $conditions = [];
    $parametres = [];
    if ($q !== '') {
        $conditions[] = 'designation LIKE :q';
        $parametres['q'] = '%' . $q . '%';
    }
    if ($etat !== '') {
        $conditions[] = 'etat = :etat';
        $parametres['etat'] = $etat;
    }

    $sql = 'SELECT * FROM equipements';
    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY reference';

    $requete = connecter()->prepare($sql);
    $requete->execute($parametres);

    vue('liste', [
        'equipements' => $requete->fetchAll(),
        'q'           => $q,
        'etat'        => $etat,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute(['id' => $id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $requete->execute(['id' => $id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $requete->fetchAll(),
    ], $equipement['designation']);
}

function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    $equipements = connecter()
        ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue('formulaire', [
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
        'equipements' => $equipements,
    ], 'Nouveau prêt');
}

function action_formulaire(): void
{
    afficher_formulaire([
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ]);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
    }

    $requete = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'");
    $requete->execute(['id' => $valeurs['equipement']]);
    if ($requete->fetchColumn() == 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if (!empty($erreurs)) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
        );
        $requete->execute([
            'equipement_id'      => $valeurs['equipement'],
            'emprunteur'         => $valeurs['emprunteur'],
            'email'              => $valeurs['email'],
            'date_sortie'        => $valeurs['date_sortie'],
            'date_retour_prevue' => $valeurs['date_retour'],
            'remarques'          => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
        ]);

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $requete->execute(['id' => $valeurs['equipement']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $requete->execute(['id' => $id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare('UPDATE prets SET date_retour_effective = :aujourdhui WHERE id = :id');
        $requete->execute(['aujourdhui' => date('Y-m-d'), 'id' => $id]);

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $requete->execute(['id' => $pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}
