<?php
/**
 * views/articles/show.php
 *
 * Vue "détail d'un article". Reçoit $article (tableau ou null)
 * et $categories/$categorieActive pour le header.
 */
require __DIR__ . '/../partials/header.php';
?>

    <?php if (!$article): ?>
        <p class="empty-state">Article introuvable.</p>
        <p style="text-align:center;"><a href="index.php">&larr; Retour à l'accueil</a></p>
    <?php else: ?>
        <div class="article-card">
            <h3><?= htmlspecialchars($article['titre']) ?></h3>
            <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
            <span class="meta">
                <?= htmlspecialchars($article['categorie']) ?> —
                Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?>
            </span>
            <div class="card-actions">
                <a href="index.php?action=edit&id=<?= $article['id'] ?>" class="btn btn-edit">Modifier</a>
                <form action="index.php?action=delete" method="post"
                      onsubmit="return confirm('Supprimer définitivement cet article ?');">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <button type="submit" class="btn btn-delete">Supprimer</button>
                </form>
            </div>
        </div>
        <p style="text-align:center; margin-top:20px;"><a href="index.php">&larr; Retour à l'accueil</a></p>
    <?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
