# MaBagnole — Location de véhicules

Application web de location de véhicules avec blog technique, commentaires et espace membre, développée en **PHP 8.2 orienté objet** avec une architecture **MVC** sur mesure et **MySQL 8.4**.

[**▶ Voir la démo vidéo (1min35)**](demo.mp4) — inscription → catalogue → réservation → avis → blog → dashboard admin.

## Fonctionnalités

### Espace client
- Inscription / connexion (bcrypt, rate-limiting, session sécurisée)
- Catalogue véhicules : **recherche** (modèle, matricule, catégorie), **filtre par catégorie**, **pagination**
- Fiche véhicule : détails, disponibilités, réservations en cours
- **Réservation** avec dates et lieux + validation serveur (chevauchement de dates, dates passées)
- **Avis notés (1-5)** sur les véhicules loués — modifier / soft-delete ses propres avis
- Dashboard : commentaires, réservations et avis personnels

### Blog
- Articles par thème, recherche plein texte (titre + contenu), pagination
- Commentaires avec CRUD complet (propriétaire uniquement)

### Administration
- Dashboard avec **statistiques** (articles, commentaires, véhicules, réservations, avis, clients)
- Gestion des **thèmes** de blog (CRUD + activation)
- Gestion des **catégories** de véhicules (CRUD + suppression protégée)
- **Édition** des véhicules (propriétaire ou admin)
- **Gestion des réservations** : confirmer / remettre en attente / annuler
- **Insertion en masse** : véhicules et catégories via textarea (une ligne par entrée)

## Stack

| Couche | Technologie |
|---|---|
| Backend | PHP 8.2 procédural → MVC maison (Router, Controllers, Views) |
| Base de données | MySQL 8.4 via PDO (requêtes préparées) |
| Frontend | HTML + Tailwind CSS (CDN), style brutalist |
| Infra | Docker Compose (PHP/Apache + MySQL) |

## Architecture

```
index.php                  → front controller (déclaration des routes)
.htaccess                  → rewrite SEO-friendly vers index.php
bootstrap.php              → session, autoload, CSRF, headers sécurité
app/
├── Core/Router.php        → routing GET/POST avec paramètres {id}
├── helpers.php            → view(), partial(), redirect(), require_auth(), pdo()
├── Controllers/           → logique métier (Auth, Blog, Article, Comment, Vehicule, Avis, Dashboard)
└── Views/                 → templates HTML + partials (head, header, footer)
classes/                   → modèles PDO (Database singleton, Vehicule, Reservation, Avis, Categorie, blog/*)
docker/                    → Dockerfile PHP/Apache + init.sql (schéma + seed)
```

**Design patterns** : Singleton (`Database`), MVC, DAO (modèles), Repository-like (requêtes encapsulées dans les classes).

## Démarrage

```bash
docker compose up -d
# → http://localhost:8090
```

### Comptes de démo

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | `admin@gmail.com` | `admin` |
| Client | `client@test.com` | `test1234` |

## Structure de la base de données

`users` (rôles `user`/`admin`) · `categories` · `vehicules` (propriétaire FK) · `reservations` (statuts : `en_attente`/`confirmee`/`annulee`) · `avis` (note 1-5, soft delete) · `articles`/`themes`/`commentaires`/`tags` (blog)

## Sécurité

- CSRF sur tous les formulaires POST
- Requêtes 100% préparées (PDO)
- `htmlspecialchars` sur toutes les sorties
- Rate-limiting login, `session_regenerate_id`, bcrypt
- Ownership vérifié : commentaires, avis, véhicules
- Validation métier : chevauchement de dates de réservation, unicité immatriculation

## Routes principales

| Route | Description |
|---|---|
| `/` | Accueil |
| `/blog`, `/article/{id}` | Blog + article |
| `/vehicules`, `/vehicule/{id}` | Catalogue + fiche véhicule |
| `/vehicule/{id}/modifier` | Édition véhicule (owner/admin) |
| `/vehicule/{id}/avis` | Poster/modifier un avis |
| `/avis/{id}/modifier`, `/avis/supprimer` | Gestion des avis |
| `/connexion`, `/inscription`, `/logout` | Auth |
| `/dashboard` | Espace client |
| `/admin` | Console administrateur |
