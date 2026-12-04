# Réseau animaux

Réseau social qui permet aux propriétaires d'animaux de créer un profil pour chacun de leurs animaux. Ils peuvent ajouter leurs animaux dans des groupes (un chien dans le groupe des chiens, un hamster avec les autres hamsters), publier des photos, commenter et aimer les publications, et organiser des activités pour que les animaux socialisent.

**Adresse publique :** https://reseau-animaux.onrender.com
**Interface Vue :** https://reseau-animaux.onrender.com/app

> Le service gratuit de Render se met en veille après une période d'inactivité. Le premier chargement peut prendre jusqu'à 50 secondes.

## Problème à résoudre

Offrir un réseau social dédié uniquement aux animaux de compagnie et à leurs propriétaires.

## Personnes qui utiliseront l'application

Les propriétaires d'un ou plusieurs animaux, quelle que soit l'espèce (chat, chien, hamster, oiseau…).

## Ressources

- **Ressource principale :** animaux
- **Ressources liées :** comptes (propriétaires), groupes, activités (rencontres), publications, commentaires, likes

## Récits utilisateurs

| #   | Récit                             | Critères d'acceptation                                               |
| --- | --------------------------------- | -------------------------------------------------------------------- |
| 1   | Créer un compte                   | Refusé si des informations manquent; refusé si le compte existe déjà |
| 2   | Créer le profil de mes animaux    | Refusé si des informations manquent; refusé si l'animal existe déjà  |
| 3   | Inscrire un animal à une activité | Refusé si l'activité est pleine; un message est envoyé sur le compte |
| 4   | Publier du contenu sur un animal  | Refusé sans fichier; refusé sans profil d'animal choisi              |
| 5   | Ajouter un animal dans un groupe  | Refusé sans groupe choisi; badge du groupe sur le profil             |
| 6   | Créer une activité                | Refusé sans lieu ou nombre de places; rappel affiché                 |
| 7   | Modifier le profil d'un animal    | Refusé si non connecté; message de confirmation                      |
| 8   | Supprimer le profil d'un animal   | Refusé si non connecté; message de confirmation                      |

Ajouts : likes et commentaires sur les publications, recherche, désinscription d'une activité depuis les messages, suppression de publications et d'activités par leur propriétaire, interface inspirée d'Instagram.

## Technologies

Laravel 12, PHP 8.2, MySQL 8, Docker, Vue 3 (Vue Router, Axios, Vite), Laravel Sanctum, GitHub Actions, Render, filess.io (MySQL), Supabase Storage (images).

## Démarrer le projet en local

Prérequis : Docker Desktop (et WSL sous Windows).

```bash
git clone https://github.com/gaelle0-0/ApplicationWeb.git
cd ApplicationWeb
cp .env.example .env                      # puis ajuster les valeurs locales
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

- Site Blade : http://localhost:8080
- Interface Vue : http://localhost:8080/app

Le seeder crée les 10 groupes d'animaux et des données de démonstration.

## Compiler l'interface Vue

```bash
docker compose run --rm node npm install
docker compose run --rm node npm run build      # fichiers compilés dans public/build
```

Pendant le développement (rechargement automatique) :

```bash
docker compose run --rm --service-ports node npm run dev -- --host 0.0.0.0
```

## Tests

```bash
docker compose exec app php artisan test
```

Les tests utilisent une base SQLite en mémoire (`phpunit.xml`) et simulent les services externes (`Http::fake`, `Storage::fake`, `Notification::fake`). Ils couvrent, pour chaque récit, le cas qui réussit et les refus (validation, non connecté, autre compte), ainsi que l'API.

Le workflow GitHub Actions (`.github/workflows/ci.yml`) compile Vue, construit l'image Docker et exécute les suites Unit et Feature à chaque push et pull request.

## API HTTP/JSON

Toutes les requêtes envoient `Accept: application/json`. Les écritures exigent un jeton obtenu avec `POST /api/login`, envoyé dans `Authorization: Bearer <jeton>`.

| Méthode et chemin                 | Paramètres                           | Accès                         | Réponses                         |
| --------------------------------- | ------------------------------------ | ----------------------------- | -------------------------------- |
| `POST /api/login`                 | `email`, `password`                  | Public, 6 essais/minute       | 200 avec `token`, 422, 429       |
| `POST /api/logout`                | aucun                                | Jeton Sanctum                 | 204, 401                         |
| `GET /api/animaux`                | `page` facultatif                    | Public, animaux publiés       | 200 avec `data`, `links`, `meta` |
| `GET /api/animaux/{animal}`       | identifiant                          | Public, animal publié         | 200, 404                         |
| `POST /api/animaux`               | `nom`, `espece`; `image` facultative | Jeton, rôle member ou manager | 201, 401, 403, 422               |
| `PUT/PATCH /api/animaux/{animal}` | `nom`, `espece`, `image`             | Jeton, propriétaire           | 200, 401, 403, 404, 422          |
| `DELETE /api/animaux/{animal}`    | identifiant                          | Jeton, propriétaire           | 204, 401, 403, 404               |

- Le propriétaire d'un animal créé vient toujours du jeton; un `user_id` envoyé est ignoré.
- Les routes sont limitées à 60 requêtes par minute (429 au-delà).

Exemple : `GET /api/animaux/15`

```json
{
    "data": {
        "id": 15,
        "nom": "Filou",
        "espece": "Chat",
        "published_at": "2026-11-05T06:17:47.000000Z",
        "image_url": "http://localhost:8080/storage/animaux/exemple.webp",
        "author": { "id": 3, "name": "Mia" }
    }
}
```

### Collection Postman

La collection se trouve dans `testpostman/`. Après l'import, créez un environnement avec :

| Variable        | Valeur                                          |
| --------------- | ----------------------------------------------- |
| `email`         | courriel d'un compte de test                    |
| `password`      | mot de passe de ce compte                       |
| `jeton_postman` | vide (rempli automatiquement par « Connexion ») |

La variable de collection `base_url` vaut `http://localhost:8080/api`. Pour la production, définissez `base_url` = `https://reseau-animaux.onrender.com/api` dans un environnement `prod`.

## Déploiement

- **Hébergement :** Render, plan gratuit, construit avec `Dockerfile.prod` (Vue compilé dans l'image) et décrit par `render.yaml`.
- **Déploiement continu :** Render déploie la branche `main` après la réussite du CI (`autoDeployTrigger: checksPass`).
- **Démarrage :** `docker/entrypoint-prod.sh` applique `php artisan migrate --force`, crée le lien de stockage et lance Apache. Aucun seeder n'est lancé en production.
- **Base de données :** MySQL persistant sur filess.io.
- **Images :** Supabase Storage (bucket public `images`), pour qu'elles survivent aux redéploiements.
- **Santé :** `/up`

### Variables à configurer dans Render

Les valeurs secrètes ne sont jamais dans Git.

| Variable                                                                                                                                                | Rôle                                                                         |
| ------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `APP_ENV`, `APP_DEBUG`, `APP_LOCALE`, `LOG_CHANNEL`, `LOG_LEVEL`                                                                                        | Fixées dans `render.yaml` (`production`, `false`, `fr`, `stderr`, `warning`) |
| `APP_KEY`                                                                                                                                               | Clé générée avec `php artisan key:generate --show`                           |
| `APP_URL`                                                                                                                                               | Adresse HTTPS publique                                                       |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`                                                                                       | Connexion MySQL (filess.io)                                                  |
| `SESSION_SECURE_COOKIE`                                                                                                                                 | `true`                                                                       |
| `SANCTUM_STATEFUL_DOMAINS`                                                                                                                              | Hôte public, sans `https://`                                                 |
| `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY`                                                                                                            | Google reCAPTCHA (domaine public autorisé dans la console)                   |
| `PUBLIC_DISK`, `SUPABASE_BUCKET`, `SUPABASE_ENDPOINT`, `SUPABASE_REGION`, `SUPABASE_ACCESS_KEY_ID`, `SUPABASE_SECRET_ACCESS_KEY`, `SUPABASE_PUBLIC_URL` | Stockage des images sur Supabase                                             |

## Utilisation d'un agent IA

- **Agent :** Claude (Anthropic)
- **Test visé :** `tests/Feature/CreationAnimalTest.php` (récit 2 : créer le profil d'un animal)
- **Prompt :** « Fais-moi les tests de création d'animaux fais les comme mes notes de cours demandent. »
- **Commit :** `28e4bf5` (tests de création d'animal et correction du bogue trouvé par le test)
- **Vérifications effectuées :**
    - J'ai relu chaque assertion et vérifié qu'elle correspond à un critère du récit.
    - J'ai exécuté les tests localement.
    - Le test `test_un_animal_en_double_est_refuse` a échoué : il a révélé que la règle d'unicité manquait donc je l'ai corrigé `EnregistrerAnimalRequest` sans modifier le test (commit [identifiant]).
    - J'ai cassé volontairement une assertion pour vérifier que le CI devient rouge, puis je l'ai remis comme il etait dans le prochain commit.

### pour les récits

- **Agent :** Claude (Anthropic)
- **Récit visé :** récit 5, ajouter mes animaux dans des groupes
- **Prompt :** « Fais-moi la création de groupes d'animaux comme oiseaux, chien, chat, hamster. Prends les 10 espèces d'animaux les plus populaires en animal de compagnie pour faire les groupes. Les groupes vont être de base dans la base de données pour qu'un propriétaire décide d'ajouter son animal dans un groupe ou non. »
- **Commit :** `118edc6` (ajout des 10 groupes d'animaux de base)
- **Vérifications effectuées :**
    - J'ai demandé seulement la création des groupes d'abord, puis l'ajout d'un animal dans un groupe à une étape séparée.
    - J'ai réutilisé le modèle `Groupe` et la migration qui existaient déjà au lieu d'en créer de nouveaux.
    - J'ai remarqué que les champs `nom` et `espece` étaient redondants (hamster et cochon d'Inde sont aussi des rongeurs) et j'ai gardé seulement le nom.
    - J'ai testé le refus sans groupe choisi et l'affichage du badge dans le navigateur, puis avec `AnimalGroupeTest`.
    - En production, j'ai constaté que le seeder ne s'exécute pas; j'ai ajouté une migration de données pour créer les groupes.
