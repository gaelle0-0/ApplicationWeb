<?php

declare(strict_types=1);

class ControleurProprietaire
{
    private $proprietaires;
    private $authentification;
    private $vue;
    private $animaux;

    public function __construct(
        Proprietaire $proprietaires,
        Authentification $authentification,
        Vue $vue,
        Animal $animaux

    ) {
        $this->proprietaires = $proprietaires;
        $this->authentification = $authentification;
        $this->vue = $vue;
        $this->animaux = $animaux;
    }

    public function connexion(?string $erreur = null, string $identifiant = ''): void
    {
        $this->vue->afficher(
            'proprietaires/connexion',
            compact('erreur', 'identifiant'),
            'Connexion'
        );
    }

    public function authentifier(array $donnees): void
    {
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $proprietaire = $this->proprietaires->obtenirParIdentifiant($identifiant);

        if ($proprietaire === null
            || !password_verify($motDePasse, $proprietaire['mot_de_passe'])) {
            $this->connexion('Identifiant ou mot de passe invalide.', $identifiant);
            return;
        }

        $this->authentification->connecter($proprietaire);
        header('Location: index.php?action=animaux');
        exit;
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        header('Location: index.php?action=animaux');
        exit;
    }
    public function inscription(?string $erreur = null, string $nom = '', string $identifiant = ''): void
    {
        $this->vue->afficher(
            'proprietaires/insccription',
            compact('erreur', 'nom', 'identifiant'),
            'Inscription'
        );
    }
    public function inscrire(array $donnees): void
    {
        $nom = trim((string) ($donnees['nom'] ?? ''));
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $confirmation = (string) ($donnees['confirmation'] ?? '');

        if ($motDePasse !== $confirmation) {
            $this->inscription('Les mots de passe ne correspondent pas.', $nom, $identifiant);
            return;
        }

        try {
            $idProprietaire = $this->proprietaires->ajouter($nom, $identifiant, $motDePasse);
            $proprietaire = [
                'id' => $idProprietaire,
                'nom' => $nom,
                'identifiant' => $identifiant,
            ];
            $this->authentification->connecter($proprietaire);
            header('Location: index.php?action=animaux');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $this->inscription('Cet identifiant est déjà utilisé.', $nom, $identifiant);
                return;
            }
            throw $e; 
        }
    }

    public function compte(): void
    {
        $utilisateur = $this->authentification->utilisateur();

        if ($utilisateur === null) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $this->vue->afficher('proprietaires/compte', [
            'utilisateur' => $utilisateur,
            'animaux' => $this->animaux->obtenirPourProprietaire($utilisateur['id']),
            'pageActive' => 'proprietaires',
        ], 'Compte');
    }
}