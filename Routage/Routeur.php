<?php
declare(strict_types=1);

class Routeur
{
    private $controleurAnimal;
    private $controleurInformation;
    private $controleurRecit;
    private $controleurProprietaire;
    private $controleurErreur;
    private $controleurAccueil;

    public function __construct(
        ControleurAnimal $controleurAnimal,
        ControleurInformation $controleurInformation,
        ControleurRecit $controleurRecit,
        ControleurProprietaire $controleurProprietaire,
        ControleurErreur $controleurErreur,
        ControleurAccueil $controleurAccueil
    ) {
        $this->controleurAnimal = $controleurAnimal;
        $this->controleurInformation = $controleurInformation;
        $this->controleurRecit = $controleurRecit;
        $this->controleurProprietaire = $controleurProprietaire;
        $this->controleurErreur = $controleurErreur;
        $this->controleurAccueil = $controleurAccueil;
    }

    public function router(): void
    {
        $action = $_GET['action'] ?? 'accueil';

        switch ($action) {
            case 'accueil':
                $this->controleurAccueil->afficher();
                break;
            case 'animaux':
                $this->controleurAnimal->index();
                break;
            case 'animal':
                $this->controleurAnimal->afficher($this->lireIdGet());
                break;
            case 'information-formulaire':
                $this->controleurInformation->afficherFormulaire($this->lireIdGet());
                break;
            case 'information-ajouter':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurInformation->ajouter();
                break;
            case 'information-confirmer-suppression':
                $this->controleurInformation->confirmerSuppression($this->lireIdGet());
                break;
            case 'information-supprimer':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurInformation->supprimer($this->lireIdPost());
                break;
            case 'recits':
                $this->controleurRecit->afficher();
                break;
            case 'connexion':
                $this->controleurProprietaire->connexion();
                break;
            case 'authentification':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurProprietaire->authentifier($_POST);
                break;
            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurProprietaire->deconnecter();
                break;
            case 'proprietaires':
                $this->controleurProprietaire->compte();
                break;
            case 'inscription':
                $this->controleurProprietaire->inscription();
                break;
            case 'inscrire':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurProprietaire->inscrire($_POST);
                break;
            case 'animal-formulaire':
                $this->controleurAnimal->afficherFormulaire();
                break;
            case 'ajouter_animal':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAnimal->ajouter($_POST);
                break;
            case 'supprimer_animal':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAnimal->supprimer($this->lireIdPost());
                break;
            case 'modifier_animal':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAnimal->modifier($this->lireIdPost(), $_POST);
                break;
            default:
                $this->controleurErreur->afficher('Page introuvable.', 404);
        }
    }

    private function lireIdGet(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function lireIdPost(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function exigerEcriture($jeton): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requête refusée.', 403);
        }
    }
}