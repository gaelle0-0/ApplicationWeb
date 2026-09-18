<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/animal-modele.php';
require_once __DIR__ . '/Modeles/information-modele.php';
require_once __DIR__ . '/Controleurs/animal-controleur.php';
require_once __DIR__ . '/Controleurs/erreur-controleur.php';
require_once __DIR__ . '/Controleurs/information-controleur.php';
require_once __DIR__ . '/Controleurs/index-controleur.php';
require_once __DIR__ . '/Controleurs/recits-controlleur.php';

demarrerSession();
$action = $_GET['action'] ?? 'animaux';

try {
    require_once __DIR__ . '/config/database.php';

    switch ($action) {
        case 'animaux':
            afficherAnimaux($pdo);
            break;

        case 'animal':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            afficherAnimal($pdo, $id);
            break;

        case 'information-formulaire':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            afficherFormulaireInformation($pdo, $id);
            break;

        case 'information-ajouter':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            ajouterInformationAction($pdo);
            break;

        case 'confirmer-suppression-information':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            confirmerSuppressionInformation($pdo, $id);
            break;

        case 'supprimer-information':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            supprimerInformationAction($pdo, $id);
            break;
        case 'accueil':
            afficherIndex($pdo);
            break;
        case 'recits':
            afficherRecits($pdo);
            break;

        default:
            afficherErreur('Page introuvable.', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    echo $exception->getMessage(); // TEMPORAIRE
    afficherErreur('Une erreur empêche le traitement de la demande.', 500);
}