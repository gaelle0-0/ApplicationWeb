<?php ob_start(); ?>
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>


<h3>Liste des récits utilisateurs et des critères d'acceptation</h3>
<ol>
    <li>Comme utilisateur, je veux créer un compte afin d'avoir accès au réseau sociaux</li>
    <ul>
        <li>Refusé si des informations sont manquantes</li>
        <li>Refusé si un compte existe déjà</li>
    </ul>
    <li>Comme utilisateur, je veux créer des profils pour chacun de mes animaux de compagnie</li>
    <ul>
        <li>Refusé si des informations sont manquantes</li>
        <li>Refusé si un animal existe déjà</li>
    </ul>
    <li>Comme utilisateur, je veux inscrire un de mes animaux de compagnie dans une activité</li>
    <ul>
        <li>Refusé si l'activité est pleine</li>
        <li>Quand inscrit il va recevoir un message sur son compte</li>
    </ul>
    <li>Comme utilisateur, je veux pouvoir publier du contenu a propos des animaux de compagnie</li>
    <ul>
        <li>Refusé si un fichier n'est pas sélectionné</li>
        <li>Refusé si l'utilisateur n'a pas sélectionner un profil pour l'ajouter a celui-ci</li>
    </ul>
    <li>Comme utilisateur, je veux pouvoir ajouter mes animaux dans des groupes</li>
    <ul>
        <li>Refusé si un groupe n'est pas sélectionné</li>
        <li>Quand ajouter dans le groupe il va y avoir un badge du groupe sur le profil de l'animal</li>
    </ul>
    <li>Comme utilisateur, je veux pouvoir créer une nouvelle activité</li>
    <ul>
        <li>Refusé s'il manque des informations comme le nombre de place et l'endroit</li>
        <li>Va mettre un rappel dans l'accueil pour rappeler l'activité</li>
    </ul>
    <li> <strong>Comme utilisateur, je veux pouvoir modifier les profils des animaux</strong></li>
    <ul>
        <li>Refusé si l'utilisateur n'est pas connecter</li>
        <li>Va afficher un message qui va confirmer les changement du profil a la suite du changement</li>
    </ul>
    <li>Comme utilisateur, je veux pouvoir supprimer les profils des animaux</li>
    <ul>
        <li>Refusé si l'utilisateur n'est pas connecter</li>
        <li>Va afficher un message qui va confirmer la suppression du profil a la suite de la suppression</li>
    </ul>
</ol>