<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '\config\database.php';
    require_once __DIR__ . '\Modeles\animal-modele.php';
    require_once __DIR__ . '\Controleurs\animal-controleur.php';

    afficherAnimal($pdo);
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les animaux.';
    require __DIR__ . '\Vues\erreur.php';
}