# Cahier des Charges – BiblioWeb

## 1. Présentation du projet

**Nom du projet :** BiblioWeb  
**Type :** Application web de gestion de bibliothèque  
**Contexte :** Projet de développement web (cursus académique)  
**Année :** 2026

BiblioWeb est une application web permettant à un utilisateur de consulter un catalogue de livres, d'effectuer des recherches et de gérer une liste de lecture personnelle.

---

## 2. Objectifs

- Offrir une interface de consultation d'un catalogue de livres.
- Permettre la recherche de livres par titre ou par auteur.
- Afficher les détails complets d'un livre (titre, auteur, maison d'édition, disponibilité, description).
- Permettre à l'utilisateur d'ajouter ou de retirer des livres de sa liste de lecture personnelle.
- Fournir une interface simple, responsive et accessible.

---

## 3. Périmètre fonctionnel

### 3.1 Pages de l'application

| Page            | Fichier          | Description                                      |
|-----------------|------------------|--------------------------------------------------|
| Accueil         | `index.html`     | Page d'entrée avec formulaire de recherche       |
| Catalogue       | `results.html`   | Affichage de tous les livres ou résultats filtrés |
| Détails         | `details.html`   | Fiche complète d'un livre                        |
| Ma liste        | `wishlist.html`  | Liste de lecture personnelle de l'utilisateur    |

### 3.2 Fonctionnalités

#### Recherche
- Champ de recherche accessible depuis la page d'accueil et le catalogue.
- Recherche effectuée sur le titre et l'auteur (filtre `LIKE` SQL).
- Redirection vers la page Catalogue avec le paramètre `?q=` en query string.
- Affichage d'un message si aucun résultat n'est trouvé.

#### Catalogue
- Affichage de tous les livres si aucun terme de recherche n'est fourni.
- Affichage des livres filtrés selon la requête.
- Chaque livre affiché avec : titre, auteur, maison d'édition, disponibilité (nombre d'exemplaires).
- Lien « Détails » vers la fiche complète.

#### Fiche détail
- Affichage complet : titre, auteur, maison d'édition, nombre d'exemplaires, description.
- Indicateur visuel de disponibilité (disponible / indisponible).
- Bouton « Ajouter à ma liste ».
- Lien vers la liste de lecture.

#### Liste de lecture
- Affichage des livres ajoutés par l'utilisateur sous forme de tableau.
- Colonnes : titre (lien vers détails), auteur, date d'emprunt, date de retour prévue, action.
- Bouton de suppression (retrait de la liste) avec confirmation.
- Message si la liste est vide.

---

## 4. Architecture technique

### 4.1 Stack

| Couche      | Technologie           |
|-------------|----------------------|
| Frontend    | HTML5, CSS3, JavaScript (Vanilla) |
| Backend     | PHP (API REST JSON)  |
| Base de données | MySQL / MariaDB  |
| Serveur     | Apache / XAMPP (local) |

### 4.2 Structure des fichiers

```
/
├── index.html
├── results.html
├── details.html
├── wishlist.html
├── css/
│   └── style.css
├── js/
│   └── main.js
├── php/
│   ├── config.php
│   ├── search.php
│   ├── details.php
│   ├── add_to_wishlist.php
│   ├── remove_from_wishlist.php
│   └── wishlist.php
└── sql/
    └── bibliotheque.sql
```

### 4.3 Base de données

**Base :** `bibliotheque` (encodage `utf8mb4`)

#### Table `livres`
| Colonne            | Type           | Description                    |
|--------------------|----------------|--------------------------------|
| `id`               | INT (PK, AUTO) | Identifiant unique             |
| `titre`            | VARCHAR(100)   | Titre du livre                 |
| `auteur`           | VARCHAR(100)   | Nom de l'auteur                |
| `description`      | TEXT           | Résumé / description           |
| `maison_edition`   | VARCHAR(100)   | Maison d'édition               |
| `nombre_exemplaire`| INT            | Nombre d'exemplaires dispo     |

#### Table `lecteurs`
| Colonne   | Type         | Description              |
|-----------|--------------|--------------------------|
| `id`      | INT (PK, AUTO)| Identifiant unique      |
| `nom`     | VARCHAR(100) | Nom du lecteur           |
| `prenom`  | VARCHAR(100) | Prénom du lecteur        |
| `email`   | VARCHAR(100) | Email (unique)           |

#### Table `liste_lecture`
| Colonne        | Type  | Description                            |
|----------------|-------|----------------------------------------|
| `id_livre`     | INT   | FK → `livres.id`                       |
| `id_lecteur`   | INT   | FK → `lecteurs.id`                     |
| `date_emprunt` | DATE  | Date d'ajout / d'emprunt               |
| `date_retour`  | DATE  | Date de retour prévue (+30 jours)      |

Clé primaire composite : (`id_livre`, `id_lecteur`)

### 4.4 API PHP (endpoints)

| Endpoint                    | Méthode | Paramètres              | Réponse                            |
|-----------------------------|---------|-------------------------|------------------------------------|
| `php/search.php`            | GET     | `?q=<terme>`            | `[{id, titre, auteur, ...}]`       |
| `php/details.php`           | GET     | `?id=<id>`              | `{id, titre, auteur, ...}`         |
| `php/wishlist.php`          | GET     | –                       | `[{id, titre, auteur, dates...}]`  |
| `php/add_to_wishlist.php`   | POST    | `{id_livre}`            | `{message}` ou `{error}`           |
| `php/remove_from_wishlist.php` | POST | `{id_livre}`            | `{message}` ou `{error}`           |

Toutes les réponses sont en **JSON** (`Content-Type: application/json; charset=utf-8`).

---

## 5. Règles métier

- L'utilisateur courant est fixé à `DEFAULT_LECTEUR_ID = 1` (pas de système d'authentification dans cette version).
- Un livre ne peut être ajouté qu'une seule fois à la liste d'un même lecteur (contrainte PK composite).
- La date de retour est calculée automatiquement à **+30 jours** après l'ajout.
- La suppression d'un livre dans `liste_lecture` est cascade depuis `livres`.
- La recherche vide retourne un tableau vide (pas de chargement automatique de tout le catalogue via `search.php` sans paramètre ; le catalogue complet utilise `?q=%25`).

---

## 6. Contraintes techniques

- Requêtes SQL **préparées** (protégées contre les injections SQL).
- Encodage UTF-8 (`utf8mb4`) sur toute la chaîne (BDD → PHP → HTML).
- Pas de framework frontend — JavaScript natif uniquement.
- Interface responsive (CSS Grid, unités relatives).
- Aucun système d'authentification dans cette version.

---

## 7. Données de démonstration

La base est pré-peuplée avec :

- **8 livres** : Le Petit Prince, 1984, L'Étranger, Les Misérables, Madame Bovary, Le Rouge et le Noir, Voyage au bout de la nuit, Notre-Dame de Paris.
- **2 lecteurs** : Marie Dupont, Jean Martin.

---

## 8. Limitations et évolutions possibles

| Limitation actuelle                        | Évolution envisageable                        |
|--------------------------------------------|-----------------------------------------------|
| Lecteur unique (id=1), pas d'auth          | Système de login / gestion multi-utilisateurs |
| Pas de pagination                          | Pagination ou scroll infini sur le catalogue  |
| Pas de filtre par disponibilité / édition  | Filtres avancés (genre, année, dispo…)        |
| Dates d'emprunt non modifiables            | Gestion des prolongations / retours           |
| Interface en français uniquement           | Internationalisation (i18n)                   |
