<?php

declare(strict_types=1);

class ControleurAnimal{
    private $animaux;
    private $proprietaires;
    private $informations;
    private $vue;
    private $erreurs;
    private $authentification;

    public function __construct(
        Animal $animaux,
        Proprietaire $proprietaires,
        Information $informations,
        Authentification $authentification,
        Vue $vue,
        ControleurErreur $erreurs

    ){
        $this->animaux = $animaux;
        $this->proprietaires = $proprietaires;
        $this->informations = $informations;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
        $this->authentification = $authentification;
    }

    public function index(): void{
        $this->vue->afficher('animaux/index', [
            'animaux' => $this->animaux->obtenirTous(), 
        ], 'Animaux');
    }

    public function afficher(int $id): void{
        $animal = $this->animaux->obtenirParId($id);

        if ($animal === null){
            $this->erreurs->afficher('Animal introuvable.', 404);
            return;
        }

        $this->vue->afficher('animaux/afficher', [
            'animal' => $animal,
            'informations' => $this->informations->obtenirPourAnimal($id),
        ], $animal['Nom']);
    }

    public function afficherFormulaire(?string $erreur = null, string $nom = '', string $espece = ''): void{

        $this->vue->afficher('animaux/ajouter', [
            'erreur' => $erreur,
            'nom' => $nom,
            'espece' => $espece,
            'pageActive' => 'proprietaires',
        ], 'Nouveau profil animal');
    }
    public function ajouter(array $donnees): void{
        $proprietaire = $this->authentification->utilisateur();

        if ($proprietaire === null) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $nom = trim((string) ($donnees['nom'] ?? ''));
        $nom = trim((string) ($donnees['nom'] ?? ''));
        $espece = trim((string) ($donnees['espece'] ?? ''));

        if ($nom === '' || $espece === '') {
            $this->afficherFormulaire('Tous les champs sont obligatoires.', $nom, $espece);
            return;
        }

        $groupeId = $this->animaux->trouverGroupeParEspece($espece);
        if ($groupeId === null) {
            $this->afficherFormulaire('Espèce invalide.', $nom, $espece);
            return;
        }

        if ($this->animaux->existePourProprietaire($nom, $proprietaire['id'])) {
            $this->afficherFormulaire('Vous avez déjà un animal avec ce nom.', $nom, $espece);
            return;
        }

        $this->animaux->ajouter($nom, $espece, $groupeId, $proprietaire['id']);

        header('Location: index.php?action=proprietaires');
        exit;
    }


}


