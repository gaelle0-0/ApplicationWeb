<?php

declare(strict_types=1);

class ControleurAnimal{
    private $animaux;
    private $proprietaires;
    private $informations;
    private $vue;
    private $erreurs;

    public function __construct(
        Animal $animaux,
        Proprietaire $proprietaires,
        Information $informations,
        Vue $vue,
        ControleurErreur $erreurs
    ){
        $this->animaux = $animaux;
        $this->proprietaires = $proprietaires;
        $this->informations = $informations;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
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
            'animal'=>$animal,
            'informations' => $this ->informations->obtenirPourAnimal($id),
        ], $animal['Nom']);
    }
}


