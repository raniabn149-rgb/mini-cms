# Mini-CMS

## Description

Mini-CMS est une application web de gestion de contenu développée avec Laravel. Elle permet de gérer des articles, des catégories et des tags.

Le projet comprend un site web et une API REST. L'API permet de consulter les articles, les catégories et les tags, et de gérer les articles avec une authentification par jeton.

## Fonctionnalités

-   Gestion des articles : création, consultation, modification et suppression.
-   Gestion des catégories et des tags.
-   Association des tags aux articles.
-   Filtrage des articles par catégorie et par tag.
-   Gestion des rôles administrateur et auteur.
-   Protection des actions avec PostPolicy.
-   API REST avec Laravel Sanctum.
-   Tests automatisés avec Pest.

## Installation

### Bash

```bash
git clone https://github.com/raniabn149-rgb/mini-cms.git
cd mini-cms

composer install
npm install

cp .env.example .env
touch database/database.sqlite

php artisan key:generate
php artisan migrate --seed

composer run dev
```

### PowerShell

```powershell
git clone https://github.com/raniabn149-rgb/mini-cms.git
cd mini-cms

composer install
npm install

copy .env.example .env
New-Item -ItemType File -Force database/database.sqlite

php artisan key:generate
php artisan migrate --seed

composer run dev
```

## Comptes de test

Les comptes sont créés automatiquement par les seeders.

| Rôle           | Email                  | Mot de passe |
| -------------- | ---------------------- | ------------ |
| Administrateur | test@example.com       | password     |
| Auteur         | Généré automatiquement | password     |

Les comptes auteurs sont générés avec Faker.

## API

L'API est accessible à l'adresse :

`http://localhost:8000/api`

### Endpoints

| Méthode   | Endpoint                     | Description                            |
| --------- | ---------------------------- | -------------------------------------- |
| GET       | `/api/categories`            | Liste des catégories                   |
| GET       | `/api/categories/{category}` | Détail d'une catégorie                 |
| POST      | `/api/login`                 | Connexion                              |
| POST      | `/api/logout`                | Déconnexion                            |
| GET       | `/api/posts`                 | Liste des articles                     |
| GET       | `/api/posts/{post}`          | Détail d'un article                    |
| POST      | `/api/posts`                 | Création d'un article                  |
| PUT/PATCH | `/api/posts/{post}`          | Modification d'un article              |
| DELETE    | `/api/posts/{post}`          | Suppression d'un article               |
| GET       | `/api/tags`                  | Liste des tags                         |
| GET       | `/api/tags/{tag}`            | Détail d'un tag                        |
| GET       | `/api/user`                  | Informations de l'utilisateur connecté |

Le filtrage des articles par tag est disponible avec :

`GET /api/posts?tag=slug-du-tag`

### Authentification par jeton

L'API utilise Laravel Sanctum pour l'authentification.

Pour obtenir un jeton, envoyer une requête POST à `/api/login` avec les identifiants au format JSON.

Exemple :

```json
{
    "email": "test@example.com",
    "password": "password"
}
```

Après une connexion réussie, l'API retourne un jeton de type Bearer.

Pour accéder aux routes protégées, ajouter cet en-tête HTTP :

`Authorization: Bearer VOTRE_JETON`

La déconnexion s'effectue avec `POST /api/logout`. Elle révoque le jeton utilisé.

### Codes d'erreur

| Code HTTP | Signification                  |
| --------- | ------------------------------ |
| 200       | Requête réussie                |
| 201       | Ressource créée                |
| 204       | Opération réussie sans contenu |
| 401       | Non authentifié                |
| 403       | Accès interdit                 |
| 404       | Ressource introuvable          |
| 422       | Erreur de validation           |

### Exemple curl.exe

Exemple de déconnexion avec un jeton :

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

Remplacer `VOTRE_JETON` par le jeton obtenu lors de la connexion.

La réponse attendue est `204 No Content`.

## Captures d'écran

Les captures d'écran présentent les différentes fonctionnalités du projet.

### Pages publiques

![Accueil](screenshots/s03-accueil.png)

![Liste des articles](screenshots/s03-articles.png)

![Détail d'un article](screenshots/s03-article.png)

### Gestion des articles et des relations

![Formulaire](screenshots/s05-formulaire.png)

![Modification](screenshots/s06-modification.png)

![Relations](screenshots/s07-liste-relations.png)

![Tags](screenshots/s07-detail-tags.png)

### Authentification et autorisations

![Connexion](screenshots/s11-connexion.png)

![Accès interdit](screenshots/s11-interdit.png)

![Menu auteur](screenshots/s12-menu-auteur.png)

### API

![Liste API](screenshots/s13-postman-liste.png)

![Erreur 422](screenshots/s13-postman-422.png)

![Création 201](screenshots/s14-postman-201.png)

![Accès interdit 403](screenshots/s14-postman-403.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

PostPolicy centralise les règles d'autorisation des articles.

Un administrateur peut modifier et supprimer tous les articles. Un auteur peut uniquement modifier et supprimer ses propres articles.

L'API utilise les mêmes règles d'autorisation que le site web. Cela évite de dupliquer les règles de sécurité et garantit un comportement cohérent.

### Pourquoi preventLazyLoading est activé

preventLazyLoading permet de détecter les chargements inutiles des relations entre les modèles.

Cette option aide à repérer le problème N+1, qui provoque un nombre excessif de requêtes SQL.

Dans ce projet, elle est activée en développement et en test, mais désactivée en production.

### Pourquoi l'API utilise des jetons et non la session

L'API utilise Laravel Sanctum avec des jetons Bearer au lieu des sessions classiques.

Chaque requête protégée envoie son jeton dans l'en-tête Authorization.

Cette méthode permet à différents clients, comme Postman ou une application mobile, d'accéder à l'API sans utiliser la session du navigateur.

Lors de la déconnexion, le jeton utilisé est révoqué.
