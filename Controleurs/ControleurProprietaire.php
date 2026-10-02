<?php

declare(strict_types=1);

class ControleurProprietaire
{
    private $proprietaires;
    private $authentification;
    private $vue;

    public function __construct(
        Proprietaire $proprietaires,
        Authentification $authentification,
        Vue $vue
    ) {
        $this->proprietaires = $proprietaires;
        $this->authentification = $authentification;
        $this->vue = $vue;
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
        $proprietaire = $this->proprietaires->trouverParIdentifiant($identifiant);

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
}