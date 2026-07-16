<?php
/**
 * header.php
 * Partie HTML commune à toutes les pages (head, header, menu de navigation).
 * On récupère la liste des catégories directement depuis la BD pour
 * construire le menu dynamiquement (au lieu de le coder en dur).
 */

// $pdo doit déjà exister (inclus via db.php avant ce fichier)
$stmtCategories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY id");
$categories = $stmtCategories->fetchAll();

// id de la catégorie actuellement affichée (0 = toutes / accueil)
$categorieActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;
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
        <a href="index.php?categorie=<?= $cat['id'] ?>"
           class="<?= $categorieActive === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<main>
