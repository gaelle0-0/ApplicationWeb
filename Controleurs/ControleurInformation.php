<?php

declare(strict_types=1);

class ControleurInformation{
    private $animaux;
    private $informations;
    private $vue;
    private $erreurs;


    public function __construct(
        Animal $animaux,
        Information $informations,
        Vue $vue,
        ControleurErreur $erreurs
    ){
        $this->animaux = $animaux;
        $this->informations = $informations;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
    }

    public function afficherFormulaire(
        int $animalId,
        array $erreurs = [],
        array $valeurs = []
    ): void{
        $animal = $this->animaux->obtenirParId($animalId);

        if ($animal === null) {
            $this->erreurs->afficher('Animal introuvable.', 404);
            return;
        }    

        $this->vue->afficher('informations/ajouter', [
            'animal' => $animal,
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ], 'Ajouter une information');
    }
    public function ajouter(): void
    {
        $animalId = filter_input(INPUT_POST, 'animal_id', FILTER_VALIDATE_INT);
        $titre = trim((string) ($_POST['titre'] ?? ''));
        $contenu = trim((string) ($_POST['contenu'] ?? ''));
        $erreurs = [];
    
        if ($animalId === false || $animalId === null) {
            $this->erreurs->afficher('Identifiant invalide.', 400);
            return;
        }

        if ($this->animaux->obtenirParId($animalId) === null) {
            $this->erreurs->afficher('Animal introuvable.', 404);
            return;
        }

        if (mb_strlen($titre) < 2 || mb_strlen($titre) > 50) {
            $erreurs['titre'] = 'Le titre doit contenir de 2 à 50 caractères.';
        }

        if (mb_strlen($contenu) < 3 || mb_strlen($contenu) > 1000) {
            $erreurs['contenu'] = 'La description doit contenir de 3 à 1000 caractères.';
        }
    
        if ($erreurs !== []) {
            $this->afficherFormulaire($animalId, $erreurs, [
                'titre' => $titre,
                'contenu' => $contenu,
            ]);
            return;
        }
    
        $this->informations->ajouter($animalId, $titre, $contenu);
        header('Location: index.php?action=animal&id=' . $animalId);
        exit;
    }

    public function confirmerSuppression(int $id): void
    {
        $information = $this->informations->obtenirParId($id);
    
        if ($information === null) {
            $this->erreurs->afficher('Information introuvable.', 404);
            return;
        }
    
        $this->vue->afficher('informations/confirmer-suppression', [
            'information' => $information,
            'animal' => $this->animaux->obtenirParId((int) $information['animal_id']),
        ], 'Confirmer la suppression');
    }

    public function supprimer(int $id): void
    {
        $information = $this->informations->obtenirParId($id);

        if ($information === null) {
            $this->erreurs->afficher('Information introuvable.', 404);
            return;
        }
    
        $this->informations->supprimer($id);
        header('Location: index.php?action=animal&id=' . $information['animal_id']);
        exit;
    }
}

