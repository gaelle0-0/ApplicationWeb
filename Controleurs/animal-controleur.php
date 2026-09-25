<?php

declare(strict_types=1);

function afficherAnimaux(PDO $pdo): void
{
    $animaux = obtenirAnimaux($pdo);
    $titrePage = 'Liste des animaux';
    $pageActive = 'animaux';

    require __DIR__ . '/../Vues/animaux/index.php';
}
function afficherAnimal(PDO $pdo, int $id): void{
    $animal = obtenirAnimal($pdo, $id);

    if ($animal === null) {
        afficherErreur('Animal introuvable.', 404);
        return;
    }

    $informations = obtenirInformations($pdo, $id);
    $titrePage = $animal['Nom'];
    $pageActive = 'animaux';

    require __DIR__ . '/../Vues/animaux/afficher.php';
}
