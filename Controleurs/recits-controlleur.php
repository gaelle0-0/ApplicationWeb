<?php
declare(strict_types=1);

function afficherRecits(PDO $pdo): void
{
    $titrePage = 'Récits';
    $contenu = '<h1>Liste des récits</h1>';
    $pageActive = 'recits';

    require __DIR__ . '/../Vues/gabarit.php';
    require __DIR__ . '/../Vues/recits/index.php';
}
