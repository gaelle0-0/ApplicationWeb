<?php

declare(strict_types=1);

function afficherFormulaireInformation(
    PDO $pdo,
    int $animalId,
    array $erreurs = [],
    array $valeurs = []
): void {
    $animal = obtenirAnimal($pdo, $animalId);

    if ($animal === null) {
        afficherErreur('Animal introuvable.', 404);
        return;
    }

    $titrePage = 'Ajouter une information';
    require __DIR__ . '/../Vues/informations/ajouter.php';
}

function ajouterInformationAction(PDO $pdo): void
{
    $animalId = filter_input(INPUT_POST, 'animal_id', FILTER_VALIDATE_INT);
    $titre = trim((string) ($_POST['titre'] ?? ''));
    $contenu = trim((string) ($_POST['contenu'] ?? ''));
    $erreurs = [];

    if ($animalId === false || $animalId === null) {
        afficherErreur('Identifiant invalide.', 400);
        return;
    }

    if (obtenirAnimal($pdo, $animalId) === null) {
        afficherErreur('Animal introuvable.', 404);
        return;
    }

    if (mb_strlen($titre) < 2 || mb_strlen($titre) > 50) {
        $erreurs['titre'] = 'Le titre doit contenir de 2 à 50 caractères.';
    }

    if (mb_strlen($contenu) < 3 || mb_strlen($contenu) > 1000) {
        $erreurs['contenu'] = 'La description doit contenir de 3 à 1000 caractères.';
    }

    if ($erreurs !== []) {
        afficherFormulaireInformation($pdo, $animalId, $erreurs, [
            'titre' => $titre,
            'contenu' => $contenu,
        ]);
        return;
    }

    ajouterInformation($pdo, $animalId, $titre, $contenu);
    header('Location: index.php?action=animal&id=' . $animalId);
    exit;
}



function supprimerInformationAction(PDO $pdo, int $id): void
{
    $information = obtenirInformation($pdo, $id);

    if ($information === null) {
        afficherErreur('Information introuvable.', 404);
        return;
    }

    supprimerInformation($pdo, $id);

    header('Location: index.php?action=animal&id=' . $information['animal_id']);
    exit;
}
function confirmerSuppressionInformation(PDO $pdo, int $id): void
{
    $information = obtenirInformation($pdo, $id);

    if ($information === null) {
        afficherErreur('Information introuvable.', 404);
        return;
    }

    $animal = obtenirAnimal($pdo, $information['animal_id']);
    $titrePage = 'Confirmer la suppression';
    require __DIR__ . '/../Vues/informations/confirmer-suppression.php';
}