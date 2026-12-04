<?php
// Chargement des données et des fonctions
require 'data/livres.php';
require 'includes/fonctions.php';

// 1. Construire la liste des catégories existantes (sans doublons)
$categories = [];
foreach ($livres as $livre) {
    if (!in_array($livre['categorie'], $categories)) {
        $categories[] = $livre['categorie'];
    }
}

// 2. Par défaut, on affiche tous les livres
$livresAffiches = $livres;
$erreur = '';

// 3. Si un paramètre "categorie" est présent dans l'URL, on le vérifie
if (isset($_GET['categorie'])) {
    $categorie = $_GET['categorie'];

    if (in_array($categorie, $categories)) {
        $livresAffiches = filtrerParCategorie($livres, $categorie);
    } else {
        $erreur = "Cette catégorie n'existe pas.";
    }
}

require 'includes/header.php';
?>

<h2>Catalogue</h2>

<p>
    Filtrer par catégorie :
    <a href="catalogue.php">Tous</a>
    <?php
    foreach ($categories as $cat) {
        echo ' | <a href="catalogue.php?categorie=' . htmlspecialchars($cat) . '">'
            . htmlspecialchars($cat) . '</a>';
    }
    ?>
</p>

<?php
if ($erreur != '') {
    // Catégorie invalide : message + retour au catalogue complet
    echo '<p class="erreur">' . $erreur . '</p>';
    echo '<p><a href="catalogue.php">Revenir au catalogue complet</a></p>';
} else {
    echo '<p>' . count($livresAffiches) . ' livre(s) affiché(s).</p>';
    ?>
    <table>
        <tr>
            <th>Titre</th><th>Auteur</th><th>Année</th>
            <th>Catégorie</th><th>Prix</th><th>Disponibilité</th>
        </tr>
        <?php
        foreach ($livresAffiches as $livre) {
            echo afficherLivre($livre);
        }
        ?>
    </table>
    <?php
}
require 'includes/footer.php';
?>