<?php
// Fonctions utilitaires de la médiathèque IPNET

// Compte les livres dont la clé "disponible" vaut true
function compterLivresDisponibles(array $livres): int
{
    $total = 0;
    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }
    return $total;
}

// Retourne uniquement les livres de la catégorie demandée
function filtrerParCategorie(array $livres, string $categorie): array
{
    $resultat = [];
    foreach ($livres as $livre) {
        if ($livre['categorie'] === $categorie) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

// Cherche un livre par son id ; retourne null s'il n'existe pas
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

// Retourne une ligne de tableau HTML (<tr>) pour un livre
function afficherLivre(array $livre): string
{
    $dispo = $livre['disponible'] ? 'Disponible' : 'Emprunté';

    return '<tr>'
        . '<td><a href="detail.php?id=' . (int) $livre['id'] . '">'
        . htmlspecialchars($livre['titre']) . '</a></td>'
        . '<td>' . htmlspecialchars($livre['auteur']) . '</td>'
        . '<td>' . htmlspecialchars((string) $livre['annee']) . '</td>'
        . '<td>' . htmlspecialchars($livre['categorie']) . '</td>'
        . '<td>' . $livre['prix'] . ' FCFA</td>'
        . '<td>' . $dispo . '</td>'
        . '</tr>';
}

// Retourne la date du jour en français, ex. : "mercredi 11 novembre 2026"
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
              'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

    return $jours[(int) date('w')] . ' ' . date('j') . ' '
        . $mois[(int) date('n')] . ' ' . date('Y');
}