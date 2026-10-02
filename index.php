<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Modeles/Animal.php';
require_once __DIR__ . '/Modeles/Information.php';
require_once __DIR__ . '/Modeles/Proprietaire.php';
require_once __DIR__ . '/Modeles/Modele.php';
require_once __DIR__ . '/Vues/Vue.php';
require_once __DIR__ . '/Controleurs/ControleurAnimal.php';
require_once __DIR__ . '/Controleurs/ControleurErreur.php';
require_once __DIR__ . '/Controleurs/ControleurInformation.php';
require_once __DIR__ . '/Controleurs/ControleurRecit.php';
require_once __DIR__ . '/Controleurs/ControleurProprietaire.php';
require_once __DIR__ . '/Controleurs/ControleurAccueil.php';
require_once __DIR__ . '/Services/Authentification.php';
require_once __DIR__ . '/Routage/Routeur.php';

$authentification = new Authentification();
$vue = new Vue($authentification);
$proprietaires = new Proprietaire($pdo);
$animaux = new Animal($pdo);
$controleurProprietaire = new ControleurProprietaire($proprietaires, $authentification, $vue, $animaux);
$informations = new Information($pdo);
$animaux = new Animal($pdo);
$controleurErreur = new ControleurErreur($vue);
$controleurAnimal = new ControleurAnimal($animaux, $proprietaires, $informations, $authentification, $vue, $controleurErreur);
$controleurInformation = new ControleurInformation($animaux, $informations, $vue, $controleurErreur);
$controleurRecit = new ControleurRecit($vue);
$controleurAccueil = new ControleurAccueil($vue);
$routeur = new Routeur($controleurAnimal, $controleurInformation, $controleurRecit, $controleurProprietaire, $controleurErreur, $controleurAccueil);
try {
    $routeur->router();
} catch (Throwable $exception) {
        echo $exception->getMessage() . ' — ' . $exception->getFile() . ' ligne ' . $exception->getLine();

    $statut = in_array($exception->getCode(), [400, 403, 404, 405], true)
        ? $exception->getCode()
        : 500;
    $message = $statut === 500
        ? 'Une erreur empêche le traitement de la demande.'
        : $exception->getMessage();

    if ($statut === 500) {
        error_log($exception->getMessage());
    }

    $controleurErreur->afficher($message, $statut);
}