# Médiathèque IPNET - Catalogue dynamique

## Description
Ce projet est un premier site web pour la médiathèque IPNET. Il affiche le
catalogue de livres de la médiathèque sous forme de pages dynamiques.

Il est réalisé en PHP 8, sans framework et sans base de données : les livres
sont stockés dans un tableau PHP (`data/livres.php`). Il s'agit du TP1 de
l'UE IT231 - Développement Web I.

## Prérequis
- PHP 8 ou supérieur
- WAMP (ou XAMPP, MAMP) installé sur l'ordinateur
- Un navigateur web

## Installation et lancement
1. Copier le dossier `mediatheque-mp1` dans le dossier web du serveur local
   (par exemple `C:\wamp64\www` avec WAMP).
2. Démarrer WAMP et attendre que l'icône dans la barre des tâches devienne verte.
3. Ouvrir `http://localhost/mediatheque-mp1` dans le navigateur.

## Fonctionnalités réalisées
- **Accueil** (`index.php`) : message de bienvenue, lien vers le catalogue,
  nombre total de livres et nombre de livres disponibles, calculés en PHP.
- **Catalogue** (`catalogue.php`) : tableau de tous les livres (titre, auteur,
  année, catégorie, prix, disponibilité) et nombre de livres affichés.
- **Filtrage par catégorie** : liens `catalogue.php?categorie=roman`. Le
  paramètre est vérifié, un message s'affiche si la catégorie n'existe pas,
  et un lien permet de revenir au catalogue complet.
- **Détail d'un livre** (`detail.php?id=3`) : informations complètes du livre.
  Un message d'erreur s'affiche si l'identifiant est absent ou invalide.
- **À propos** (`apropos.php`) : présentation de la médiathèque et date du
  jour affichée grâce à une fonction PHP.
- **Sécurité de base** : toutes les données affichées passent par
  `htmlspecialchars()`, et les paramètres de l'URL sont vérifiés.

## Fonctions PHP (`includes/fonctions.php`)
- `afficherLivre(array $livre): string` : retourne la ligne HTML d'un livre.
- `filtrerParCategorie(array $livres, string $categorie): array` : retourne
  les livres d'une catégorie.
- `trouverLivreParId(array $livres, int $id): ?array` : retourne un livre
  par son id, ou `null`.
- `compterLivresDisponibles(array $livres): int` : compte les livres disponibles.
- `dateDuJour(): string` : retourne la date du jour en français.

## Structure du projet
```
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
├── css/
│   └── style.css
└── README.md
```

## Auteur
SAMBIANI Otinppa Débora - Génie Logiciel - Année académique 2026-2027