<?php
declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Proprietaire extends Modele{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT idPropriétaire, Nom, identifiant, mot_de_passe
            FROM propriétaire
            ORDER BY idPropriétaire DESC'
        )->fetchAll();
    }
    public function obtenirParId(int $id): ?array
    {
        $proprietaire = $this->executer(
            'SELECT idPropriétaire, Nom, identifiant, mot_de_passe
            FROM propriétaire
            WHERE idPropriétaire = :id',
            ['id' => $id]
        )->fetch();
        
        return $proprietaire ?: null;
    }
}
