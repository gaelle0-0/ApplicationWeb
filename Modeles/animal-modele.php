<?php

declare(strict_types=1);

function obtenirAnimaux(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idAnimal, Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire
         FROM animal
         ORDER BY idAnimal DESC'
    );
    $requete->execute(['id' => $idAnimal]);
    $animal = $requete->fetchAll();
    return $animal ?:null;
}
function obtenirAnimal(PDO $pdo, int $id): ?array{
    $requete = $pdo->prepare(
        'SELECT id, titre, resume, contenu
         FROM animaux
         WHERE id = :id'
    );
    $requete->execute(['id' => $id]);
 
    $animal = $requete->fetch();
 
    return $animal ?: null;
}