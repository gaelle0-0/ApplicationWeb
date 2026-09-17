<?php

declare(strict_types=1);

function afficherAnimal(PDO $pdo): void
{
    $animaux = obtenirAnimaux($pdo);
    $titrePage = 'Liste des animaux';
    $pageActive = 'animaux';

    require __DIR__ . '/../Vues/animaux/index.php';
}