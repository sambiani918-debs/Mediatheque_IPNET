<?php
// Chargement des données et des fonctions
require 'data/livres.php';
require 'includes/fonctions.php';

$livre = null;
$erreur = '';

// 1. L'identifiant est-il présent dans l'URL ?
if (isset($_GET['id'])) {
    // 2. On force un entier (cours, pages 179-182)
    $id = (int) $_GET['id'];

    // 3. On cherche le livre ; la fonction renvoie null s'il n'existe pas
    $livre = trouverLivreParId($livres, $id);

    if ($livre == null) {
        $erreur = "Aucun livre ne correspond à cet identifiant.";
    }
} else {
    $erreur = "Aucun identifiant n'a été fourni.";
}

require 'includes/header.php';
?>

<h2>Détail du livre</h2>

<?php
if ($erreur != '') {
    echo '<p class="erreur">' . $erreur . '</p>';
} else {
    echo '<h3>' . htmlspecialchars($livre['titre']) . '</h3>';
    echo '<p>Auteur : ' . htmlspecialchars($livre['auteur']) . '</p>';
    echo '<p>Année : ' . htmlspecialchars($livre['annee']) . '</p>';
    echo '<p>Catégorie : ' . htmlspecialchars($livre['categorie']) . '</p>';
    echo '<p>Prix : ' . htmlspecialchars($livre['prix']) . ' FCFA</p>';

    if ($livre['disponible']) {
        echo '<p>Disponibilité : Disponible</p>';
    } else {
        echo '<p>Disponibilité : Emprunté</p>';
    }
}
?>

<p><a href="catalogue.php">Retour au catalogue</a></p>

<?php require 'includes/footer.php'; ?>