<?php
declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Proprietaire extends Modele{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT idPropriétaire AS id, nom, identifiant, mot_de_passe
            FROM propriétaire
            ORDER BY idPropriétaire DESC'
        )->fetchAll();
    }
    public function obtenirParIdentifiant(string $identifiant): ?array
    {
        $proprietaire = $this->executer(
            'SELECT idPropriétaire AS id, nom, identifiant, mot_de_passe
            FROM propriétaire
            WHERE identifiant = :identifiant',
            ['identifiant' => $identifiant]
        )->fetch();
        
        return $proprietaire ?: null;
    }

    public function ajouter(string $nom, string $identifiant, string $motDePasse): int
    {
        $this->executer(
            'INSERT INTO propriétaire (nom, identifiant, mot_de_passe)
            VALUES (:nom, :identifiant, :mot_de_passe)',
            [
                'nom' => $nom,
                'identifiant' => $identifiant,
                'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }
}
