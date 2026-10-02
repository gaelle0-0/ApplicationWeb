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
    public function trouverGroupeParEspece(string $espece): ?int
    {
        $groupe = $this->executer(
            'SELECT idGroupe FROM groupe WHERE Espece = :espece',
            ['espece' => $espece]
        )->fetch();

        return $groupe ? (int) $groupe['idGroupe'] : null;
    }

    public function existePourProprietaire(string $nom, int $proprietaireId): bool
    {
        return $this->executer(
            'SELECT 1 FROM animal
            WHERE Nom = :nom AND Propriétaire_idPropriétaire = :proprietaire_id',
            ['nom' => $nom, 'proprietaire_id' => $proprietaireId]
        )->fetch() !== false;
    }

    public function ajouter(string $nom, string $espece, int $groupeId, int $proprietaireId): int
    {
        $this->executer(
            'INSERT INTO animal (Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire)
            VALUES (:nom, :espece, :groupe_id, :proprietaire_id)',
            [
                'nom' => $nom,
                'espece' => $espece,
                'groupe_id' => $groupeId,
                'proprietaire_id' => $proprietaireId,
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function supprimer(int $id): void
    {
        $this->executer(
            'DELETE FROM animal WHERE idAnimal = :id',
            ['id' => $id]
        );
    }

    public function modifier(int $id, string $nom, string $espece, int $groupeId): void
    {
        $this->executer(
            'UPDATE animal
            SET Nom = :nom, Espece = :espece, Groupe_idGroupe = :groupe_id
            WHERE idAnimal = :id',
            [
                'id' => $id,
                'nom' => $nom,
                'espece' => $espece,
                'groupe_id' => $groupeId,
            ]
        );
    }
}


