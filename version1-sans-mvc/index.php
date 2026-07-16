<?php
/**
 * index.php
 * Page d'accueil : affiche la liste des articles.
 * Si un paramètre ?categorie=ID est présent dans l'URL, on filtre les
 * articles de cette catégorie, sinon on affiche tous les articles.
 *
 * NB : Version "sans MVC" -> tout est mélangé dans le même fichier
 * (récupération des données + logique + affichage HTML).
 */

require 'db.php';

// Récupération du paramètre de filtre (catégorie), sécurisé en entier
$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

if ($categorieId > 0) {
    // Articles d'une catégorie précise
    $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
            FROM Article a
            INNER JOIN Categorie c ON a.categorie = c.id
            WHERE a.categorie = :categorieId
            ORDER BY a.dateCreation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['categorieId' => $categorieId]);
} else {
    // Tous les articles
    $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
            FROM Article a
            INNER JOIN Categorie c ON a.categorie = c.id
            ORDER BY a.dateCreation DESC";
    $stmt = $pdo->query($sql);
}

$articles = $stmt->fetchAll();

require 'header.php';
?>

    <h2 class="page-title">Les dernières actualités</h2>

    <?php if (isset($_GET['success'])): ?>
        <p class="success-box">
            <?= $_GET['success'] === 'created' ? 'Article ajouté avec succès.' : 'Article mis à jour avec succès.' ?>
        </p>
    <?php endif; ?>

    <div class="toolbar">
        <a href="add.php" class="btn btn-primary">+ Nouvel article</a>
    </div>

    <?php if (count($articles) === 0): ?>
        <p class="empty-state">Aucun article disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <h3>
                    <a href="article.php?id=<?= $article['id'] ?>" style="text-decoration:none; color:inherit;">
                        <?= htmlspecialchars($article['titre']) ?>
                    </a>
                </h3>
                <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 260)) ?>...</p>
                <span class="meta">
                    <?= htmlspecialchars($article['categorie']) ?> —
                    <?= date('d/m/Y', strtotime($article['dateCreation'])) ?>
                </span>
                <div class="card-actions">
                    <a href="edit.php?id=<?= $article['id'] ?>" class="btn btn-edit">Modifier</a>
                    <form action="delete.php" method="post"
                          onsubmit="return confirm('Supprimer définitivement cet article ?');">
                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
                        <button type="submit" class="btn btn-delete">Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

<?php require 'footer.php'; ?>
