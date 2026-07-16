<?php
/**
 * views/partials/header.php
 *
 * Vue partielle (partial view) réutilisée par toutes les pages.
 * Elle reçoit deux variables préparées par le Controller :
 *   - $categories : liste des catégories (pour le menu)
 *   - $categorieActive : id de la catégorie actuellement sélectionnée
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Polytech Actu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <h1>Actualités Polytechniciennes</h1>
</header>

<nav class="main-nav">
    <a href="index.php" class="<?= $categorieActive === 0 ? 'active' : '' ?>">Accueil</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?action=categorie&id=<?= $cat['id'] ?>"
           class="<?= $categorieActive === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<main>
