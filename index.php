<?php
// Page d'accueil : charge les données et les fonctions
require 'data/livres.php';
require 'includes/fonctions.php';
require 'includes/header.php';
?>

<h2>Bienvenue à la médiathèque IPNET</h2>
<p>Découvrez notre catalogue de livres.</p>

<p>
    Nombre total de livres : <strong><?php echo count($livres); ?></strong><br>
    Livres disponibles : <strong><?php echo compterLivresDisponibles($livres); ?></strong>
</p>

<p><a href="catalogue.php">Voir le catalogue</a></p>

<?php require 'includes/footer.php'; ?>