<?php
/**
 * article.php
 * Affiche le détail d'un article précis (?id=...).
 */

require 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, c.libelle AS categorie
        FROM Article a
        INNER JOIN Categorie c ON a.categorie = c.id
        WHERE a.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

require 'header.php';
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
                <a href="edit.php?id=<?= $article['id'] ?>" class="btn btn-edit">Modifier</a>
                <form action="delete.php" method="post"
                      onsubmit="return confirm('Supprimer définitivement cet article ?');">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <button type="submit" class="btn btn-delete">Supprimer</button>
                </form>
            </div>
        </div>
        <p style="text-align:center; margin-top:20px;"><a href="index.php">&larr; Retour à l'accueil</a></p>
    <?php endif; ?>

<?php require 'footer.php'; ?>
