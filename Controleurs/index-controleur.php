<?php
declare(strict_types=1);

function afficherIndex(PDO $pdo): void
{
    $titrePage = 'Réseau Animaux';
    $contenu = '<h1>Bienvenue sur le réseau animaux</h1>';
    $pageActive = 'accueil';
    require __DIR__ . '/../Vues/gabarit.php';
    require __DIR__ . '/../Vues/index/index.php';
}