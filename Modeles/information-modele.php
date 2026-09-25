<?php
declare(strict_types=1);

function obtenirInformations(PDO $pdo, int $animalId): array{
    $requete = $pdo->prepare(
       'SELECT id, animal_id, titre, contenu, date_ajout
         FROM informations
         WHERE animal_id = :animal_id
         ORDER BY date_ajout DESC, id DESC'
    );
    $requete->execute(['animal_id' => $animalId]);
 
    return $requete->fetchAll();
}

function obtenirInformation(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, animal_id, titre, contenu, date_ajout
         FROM informations
         WHERE id = :id'
    );
    $requete->execute(['id' => $id]);
 
    $information = $requete->fetch();
 
    return $information ?: null;
}
 
function ajouterInformation(PDO $pdo, int $animalId, string $titre, string $contenu): int
{
    $requete = $pdo->prepare(
        'INSERT INTO informations (animal_id, titre, contenu)
         VALUES (:animal_id, :titre, :contenu)'
    );
    $requete->execute([
        'animal_id' => $animalId,
        'titre' => $titre,
        'contenu' => $contenu,
    ]);
 
    return (int) $pdo->lastInsertId();
}

function supprimerInformation(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare('DELETE FROM informations WHERE id = :id');
    $requete->execute(['id' => $id]);
 
    return $requete->rowCount() === 1;
}
