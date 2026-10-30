# nom du projet

-Réseau animaux-
Réseau social qui permet au propriétaire d'animaux de créer un profil pour chaque animals qu'il possède. Ils vont ainsi ajouter leur animaux dans des groupes (ajouter un chien avec le groupe des chiens ou ajouter un hamster avec d'autre hamster), il vont pouvoir ajouter des commentaire dans les groupes pour pouvoir communiquer entre eux et aussi s'organiser des rencontres entre animaux pour qu'ils socialisent.

## Problème à résoudre:

    -Offrir une possibilité d'avoir accès à un réseaux social dédié uniquement aux animaux

## Logiciel requis

    -Laravel, Docker et MySQL

## Étape pour récuperer le projet et préparer la base de données

    1. Démarrer la base de donner MySQL
    2. Partir le docker avec " docker compose up -d "
    3. Cliquer sur le lien pour avoir accès au site http://localhost:8080/animaux

## Étapes pour reconstruire et démarrer Laravel dans docker

    1.
    2. Mettre à on Apache et MySql
    3. S'assurer qu'ils sont allumé

## Adresse local

    http://localhost:8080/animaux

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
