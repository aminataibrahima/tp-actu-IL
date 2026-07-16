<?php
/**
 * edit.php
 * Formulaire de modification d'un article existant (?id=...), + traitement (POST).
 */

require 'db.php';
require 'functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM Article WHERE id = :id");
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: index.php');
    exit;
}

$categories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY id")->fetchAll();

$erreurs = [];
$titre       = $article['titre'];
$contenu     = $article['contenu'];
$categorieId = (int) $article['categorie'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $contenu     = trim($_POST['contenu'] ?? '');
    $categorieId = (int) ($_POST['categorie'] ?? 0);

    $erreurs = validerArticle($titre, $contenu, $categorieId, $categories);

    if (empty($erreurs)) {
        $sql = "UPDATE Article
                SET titre = :titre, contenu = :contenu, categorie = :categorie, dateModification = NOW()
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre'     => $titre,
            'contenu'   => $contenu,
            'categorie' => $categorieId,
            'id'        => $id,
        ]);

        header('Location: index.php?success=updated');
        exit;
    }
}

require 'header.php';
?>

    <h2 class="page-title">Modifier l'article</h2>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="error-box"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form class="article-form" action="edit.php?id=<?= $id ?>" method="post">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre) ?>" required>

        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie" required>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $categorieId === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="contenu">Contenu</label>
        <textarea id="contenu" name="contenu" required><?= htmlspecialchars($contenu) ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="index.php" class="btn btn-edit">Annuler</a>
        </div>
    </form>

<?php require 'footer.php'; ?>
