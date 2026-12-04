# Journal de bord - TP1 (Médiathèque IPNET)

Ce journal résume les difficultés rencontrées pendant le TP et les solutions trouvées pour progresser.

## 1. Difficultés rencontrées et solutions apportées

### La commande `php` n'était pas reconnue dans le terminal
- **Problème :** je cherchais à lancer PHP directement en ligne de commande.
- **Solution :** avec WAMP, le code s'exécute via le navigateur (`http://localhost/...`). Il n'est pas nécessaire de lancer PHP dans le terminal pour ce TP.

### Confusion entre l'invite de commandes (cmd) et PowerShell
- **Problème :** des commandes comme `ni` et le point-virgule ne fonctionnaient pas dans cmd, et des dossiers ont été créés au mauvais endroit.
- **Solution :** j'ai supprimé les dossiers mal placés et utilisé les commandes adaptées à cmd (`mkdir` pour créer un dossier, `type nul` pour un fichier vide).

### Problèmes avec Git
- **Problème :** Git n'était pas reconnu au départ, puis mon premier `commit` a été refusé.
- **Solution :** j'ai réinstallé Git et ouvert un nouveau terminal. J'ai aussi compris qu'il faut faire `git add .` (avec le point) avant chaque `commit`.

### Page blanche, puis erreur « Undefined variable »
- **Problème :** mon fichier `data/livres.php` était vide, donc PHP ne trouvait pas la variable `$livres`.
- **Solution :** j'ai activé l'affichage des erreurs pour lire le message, puis j'ai écrit mon tableau de livres dans le fichier.

### Sécuriser les paramètres passés dans l'URL
- **Problème :** il fallait éviter que le site plante si le paramètre `categorie` ou `id` était absent, invalide ou inconnu.
- **Solution :** j'ai utilisé `isset`, `in_array` et le cast `(int)`, puis j'ai testé volontairement de mauvaises URL pour vérifier que les messages d'erreur s'affichaient correctement.

## 2. Ce que j'ai retenu et appris

- **L'environnement :** installer et utiliser WAMP pour faire fonctionner un site PHP en local.
- **Le code PHP :**
  - stocker des informations dans des tableaux et les parcourir avec `foreach` ;
  - découper un site en plusieurs fichiers (`header`, `footer`, fonctions) grâce à `require` ;
  - créer des fonctions avec des paramètres typés et une valeur de retour.
- **La sécurité :** ne jamais faire confiance à ce qui arrive par l'URL (`$_GET`) et protéger l'affichage avec `htmlspecialchars()`.
- **Les bonnes pratiques :** utiliser Git régulièrement (`add`, `commit`, `log`) et savoir lire les messages d'erreur de PHP pour trouver un problème seul.