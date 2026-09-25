<?php
declare(strict_types=1);

function afficherIndex(PDO $pdo): void
{
    $titrePage = 'Réseau Animaux';
    $pageActive = 'accueil';
    ob_start();
    require __DIR__ . '/../Vues/index/index.php';
    $contenu = ob_get_clean();
    
    require __DIR__ . '/../Vues/gabarit.php';
}