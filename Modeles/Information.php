<?php
declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Information extends Modele{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT id, animal_id, titre, contenu, date_ajout
            FROM informations
            ORDER BY date_ajout DESC, id DESC'
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $information = $this->executer(
            'SELECT id, animal_id, titre, contenu, date_ajout
            FROM informations
            WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $information ?: null;
    }

    public function obtenirPourAnimal(int $animalId): array
    {
        return $this->executer(
            'SELECT id, animal_id, titre, contenu, date_ajout
            FROM informations
            WHERE animal_id = :animal_id
            ORDER BY date_ajout DESC, id DESC',
            ['animal_id' => $animalId]
        )->fetchAll();
    }

    public function ajouter(int $animalId, string $titre, string $contenu): int
    {
        $this->executer(
            'INSERT INTO informations (animal_id, titre, contenu)
            VALUES (:animal_id, :titre, :contenu)',
            [
                'animal_id' => $animalId,
                'titre' => $titre,
                'contenu' => $contenu,
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function supprimerInformation(int $id): bool
    {
        return $this->executer(
            'DELETE FROM informations WHERE id = :id',
            ['id' => $id]
        )->rowCount() === 1;
    }
}