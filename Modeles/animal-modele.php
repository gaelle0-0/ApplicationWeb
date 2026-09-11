<?php

declare(strict_types=1);

function obtenirAnimaux(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idAnimal, Nom, Espece, Groupe_idGroupe, Propriétaire_idPropriétaire
         FROM animal
         ORDER BY idAnimal DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}