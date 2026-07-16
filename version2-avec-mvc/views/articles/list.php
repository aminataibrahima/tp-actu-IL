<?php
/**
 * views/articles/list.php
 *
 * Vue "liste des articles" (page d'accueil / page filtrée par catégorie).
 * Cette vue reçoit uniquement la variable $articles (tableau) préparée
 * par le Controller. Elle ne contient AUCUNE requête SQL.
 */
require __DIR__ . '/../partials/header.php';
?>

    <h2 class="page-title">Les dernières actualités</h2>

    <?php if (isset($_GET['success'])): ?>
        <p class="success-box">
            <?= $_GET['success'] === 'created' ? 'Article ajouté avec succès.' : 'Article mis à jour avec succès.' ?>
        </p>
    <?php endif; ?>

    <div class="toolbar">
        <a href="index.php?action=create" class="btn btn-primary">+ Nouvel article</a>
    </div>

    <?php if (count($articles) === 0): ?>
        <p class="empty-state">Aucun article disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <h3>
                    <a href="index.php?action=show&id=<?= $article['id'] ?>" style="text-decoration:none; color:inherit;">
                        <?= htmlspecialchars($article['titre']) ?>
                    </a>
                </h3>
                <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 260)) ?>...</p>
                <span class="meta">
                    <?= htmlspecialchars($article['categorie']) ?> —
                    <?= date('d/m/Y', strtotime($article['dateCreation'])) ?>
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
        <?php endforeach; ?>
    <?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
