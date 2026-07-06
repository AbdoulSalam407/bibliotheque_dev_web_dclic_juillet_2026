# BiblioWeb

Application web de gestion de bibliothèque personnelle. Permet de consulter un catalogue de livres, effectuer des recherches et gérer une liste de lecture.

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Frontend | HTML5, CSS3, JavaScript Vanilla |
| Backend | PHP (API REST JSON) |
| Base de données | MySQL / MariaDB |
| Serveur local | Laragon |

---

## Prérequis

- PHP >= 7.4
- MySQL >= 5.7 ou MariaDB
- Laragon (inclut Apache, PHP, MySQL)

---

## Installation

1. Cloner ou copier le projet dans le dossier `www` de Laragon :
   ```
   C:\laragon\www\bibliotheque_dev_web_dclic_juillet_2026\
   ```

2. Démarrer Laragon (bouton "Start All").

3. Importer la base de données via phpMyAdmin (`http://localhost/phpmyadmin`) ou MySQL CLI :
   ```sql
   source sql/bibliotheque.sql
   ```

4. Vérifier la configuration dans `php/config.php` :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'bibliotheque');
   ```

5. Accéder à l'application :
   ```
   http://localhost/bibliotheque_dev_web_dclic_juillet_2026/
   ```
   ou via le virtual host automatique de Laragon :
   ```
   http://bibliotheque-dev-web-dclic-juillet-2026.test/
   ```

---

## Structure du projet

```
/
├── index.html          # Page d'accueil
├── results.html        # Catalogue et résultats de recherche
├── details.html        # Fiche détail d'un livre
├── wishlist.html       # Liste de lecture personnelle
├── css/
│   └── style.css       # Styles globaux
├── js/
│   └── main.js         # Fonctions JS partagées (toast, formatDate…)
├── php/
│   ├── config.php              # Connexion BDD + constantes
│   ├── search.php              # GET  /php/search.php?q=
│   ├── details.php             # GET  /php/details.php?id=
│   ├── wishlist.php            # GET  /php/wishlist.php
│   ├── add_to_wishlist.php     # POST /php/add_to_wishlist.php
│   └── remove_from_wishlist.php# POST /php/remove_from_wishlist.php
└── sql/
    └── bibliotheque.sql        # Schéma + données de démo
```

---

## Pages

### Accueil (`index.html`)
- Section héro avec barre de recherche
- 4 cartes explicatives (Rechercher, Consulter, Ma liste, Catalogue)

### Catalogue (`results.html`)
- Affichage de tous les livres ou résultats filtrés
- Recherche en temps réel via paramètre `?q=`
- Cartes livres : titre, auteur, édition, disponibilité, lien Détails

### Détails (`details.html`)
- Fiche complète : titre, auteur, maison d'édition, exemplaires, description
- Bouton « Ajouter à ma liste »

### Ma liste (`wishlist.html`)
- Tableau : titre, auteur, date d'emprunt, date de retour, action retirer
- État vide si la liste est vide

---

## API PHP

Toutes les réponses sont en `application/json; charset=utf-8`.

| Endpoint | Méthode | Paramètres | Description |
|----------|---------|------------|-------------|
| `php/search.php` | GET | `?q=<terme>` | Recherche par titre ou auteur |
| `php/details.php` | GET | `?id=<id>` | Détails d'un livre |
| `php/wishlist.php` | GET | — | Liste de lecture du lecteur courant |
| `php/add_to_wishlist.php` | POST | `{ id_livre }` | Ajouter un livre à la liste |
| `php/remove_from_wishlist.php` | POST | `{ id_livre }` | Retirer un livre de la liste |

---

## Base de données

### Table `livres`
| Colonne | Type | Description |
|---------|------|-------------|
| `id` | INT PK AUTO | Identifiant |
| `titre` | VARCHAR(100) | Titre du livre |
| `auteur` | VARCHAR(100) | Auteur |
| `description` | TEXT | Résumé |
| `maison_edition` | VARCHAR(100) | Éditeur |
| `nombre_exemplaire` | INT | Exemplaires disponibles |

### Table `lecteurs`
| Colonne | Type | Description |
|---------|------|-------------|
| `id` | INT PK AUTO | Identifiant |
| `nom` | VARCHAR(100) | Nom |
| `prenom` | VARCHAR(100) | Prénom |
| `email` | VARCHAR(100) UNIQUE | Email |

### Table `liste_lecture`
| Colonne | Type | Description |
|---------|------|-------------|
| `id_livre` | INT FK | Référence `livres.id` |
| `id_lecteur` | INT FK | Référence `lecteurs.id` |
| `date_emprunt` | DATE | Date d'ajout |
| `date_retour` | DATE | Retour prévu (+30 jours) |

Clé primaire composite : `(id_livre, id_lecteur)`

---

## Données de démo

8 livres pré-insérés : Le Petit Prince, 1984, L'Étranger, Les Misérables, Madame Bovary, Le Rouge et le Noir, Voyage au bout de la nuit, Notre-Dame de Paris.

2 lecteurs : Marie Dupont, Jean Martin. Le lecteur actif par défaut est `id = 1`.

---

## Limitations connues

- Pas de système d'authentification — lecteur fixé à `DEFAULT_LECTEUR_ID = 1`
- Pas de pagination sur le catalogue
- Pas de filtre par genre, disponibilité ou année

---

## Auteur

Projet réalisé dans le cadre d'un cours de développement web — 2026.
