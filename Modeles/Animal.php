<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Animal extends Modele{

    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT idAnimal, Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire
            FROM animal
            ORDER BY idAnimal DESC'
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $animal = $this->executer(
            'SELECT idAnimal, Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire
            FROM animal
            WHERE idAnimal = :id',
            ['id' => $id]
        )->fetch();
    
        return $animal ?: null;
    }
    
    public function obtenirPourProprietaire(int $proprietaireId): array
    {
        return $this->executer(
            'SELECT idAnimal, Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire
            FROM animal
            WHERE Propriétaire_idPropriétaire = :proprietaire_id
            ORDER BY Nom',
            ['proprietaire_id' => $proprietaireId]
        )->fetchAll();
    }
}


