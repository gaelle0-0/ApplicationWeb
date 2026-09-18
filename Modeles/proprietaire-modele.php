<?php
declare(strict_types=1);

function obtenirProprietaires(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idPropriétaire, Nom, Prénom, Courriel, Téléphone
         FROM propriétaire
         ORDER BY idPropriétaire DESC'
    );
    $requete->execute();
    return $requete->fetchAll();
}