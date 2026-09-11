# nom du projet

-Réseau animaux-
Réseau social qui permet au propriétaire d'animaux de créer un profil pour chaque animals qu'il possède. Ils vont ainsi ajouter leur animaux dans des groupes (ajouter un chien avec le groupe des chiens ou ajouter un hamster avec d'autre hamster), il vont pouvoir ajouter des commentaire dans les groupes pour pouvoir communiquer entre eux et aussi s'organiser des rencontres entre animaux pour qu'ils socialisent.

## Problème à résoudre:

    -Offrir une possibilité d'avoir accès à un réseaux social dédié uniquement aux animaux

## Logiciel requis

    -AMPPS, Apache, PHP et MySQL

## Versions utilisé

    php 8.2

## Étape pour récuperer le projet et préparer la base de données

    1. Cloner le projet dans le dossier www d ampps
    2. Ouvrir myAdmin dans ampps
    3. Créer une base de donnée
    4. Importer le fichier sql

## Maniere de demarrer Apache et MySQL

    1. Ouvrir Ampps
    2. Mettre à on Apache et MySql
    3. S'assurer qu'ils sont allumé

## Config Apache a utilise

    nom de fichier de config: httpd.conf
    bloc Alias:
        Alias /projet "D:/Depots/Session4/ApplicationWebTransactionnelles/projet"

        <Directory "D:/Depots/Session4/ApplicationWebTransactionnelles/projet">
            Options -Indexes +FollowSymLinks
            AllowOverride All
            Require all granted
        </Directory>
    Redémarrer Apache après chaque modification

## Adresse local

    http://localhost/projet/

## Installation

    1. Récupérer le dépôt.
    2. Importer le fichier SQL.
    3. Adapter la configuration locale sans versionner les secrets.

## Personnes qui utiliserons l'application:

    -Le propriétaire d'un ou plusieurs animaux quelque se soit (Chat, Chien, Hamster, Souris...)

## Trois ou plus rôles ou profils d'utilisation:

    -Faire des groupe de race/sorte da'animaux
    -Voir les animaux d'autre utilisateurs
    -Publié des photos/vidéos de l'animal
    -Discuter avec d'autre propriétaire d'animaux

## Ressource principale de l'application:

    -Animaux

## Quatre autres ressources liées:

    -propriétaire
    -groupe
    -rencontre
    -commentaire

## Dix fonctionnalités envisagées:

    -Créer un compte propriétaire
    -Ajouter des animaux a un compte propriétaire
    -Rejoindre un groupe d'animaux
    -Publier des photos/vidéo
    -Discuter avec d'autre propriétaire
    -Voir des publications
    -Voir les profils des autres animaux
    -Communiquer dans les groupes
    -Rechercher les diférents groupes(recherche rapides avec image d'animaux)
    -S'inscrir à une rencontre d'animaux

## Trois opérations qui modifient plusieurs données ou exigent des règles métier:

    -Modifier les infos d'un animal
    -Supprimer un animal
    -Ajouter un animal
