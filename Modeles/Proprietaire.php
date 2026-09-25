<?php
declare(strict_types=1);

require_once __DIR__ . 'Modele.php';

class Proprietaire extends Modele{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT idPropriétaire, Nom, Prénom, Courriel, Téléphone
            FROM propriétaire
            ORDER BY idPropriétaire DESC'
        )->fetchAll();
    }
}
