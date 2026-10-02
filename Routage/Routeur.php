<?php
declare(strict_types=1);

class Routeur{
    private $controleurAnimal;
    private $controleurInformation;
    private $controleurRecit;
    private $controleurErreur;

    public function __construct(
        ControleurAnimal $controleurAnimal,
        ControleurInformation $controleurInformation,
        ControleurRecit $controleurRecit,
        ControleurErreur $controleurErreur
    ){
        $this->controleurAnimal = $controleurAnimal;
        $this->controleurInformation = $controleurInformation;
        $this->controleurRecit = $controleurRecit;
        $this->controleurErreur = $controleurErreur;
    }
    
    public function router(): void{
        $action = $_GET['action'] ?? 'animaux';
        switch ($action){
            case 'animaux':
                $this->
                controleurAnimal->index();
                break;
            case 'animal':
                $this->controleurAnimal->afficher($this->lireIdGet());
                break;
            case 'information-formulaire':
                $this->controleurInformation->afficherFormulaire($this->lireIdGet());
                break;
            case 'information-ajouter':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurInformation->ajouter($_POST);
                break;
            case 'information-supprimer':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurInformation->supprimer($this->lireIdPost());
                break;
            case 'information-confirmer-suppression':
                $this->controleurInformation->confirmerSuppression($this->lireIdGet());
                break;
            case 'recits':
                $this->controleurRecit->Afficher();
                break;
            case 'connexion':
                $this->ControleurProprietaire->connexion();
                break;
            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->ControleurProprietaire->deconnecter();
                break;
            case 'authentification':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->authentifier($_POST);
                break;
            default:
                $this->controleurErreur->afficher('Page introuvable.', 404);
        }
    }

    public function lireIdGet(): int{
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    public function exigerEcriture($jeton): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requête refusée.', 403);
        }
    }
}