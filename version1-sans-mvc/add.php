<?php
/**
 * add.php
 * Formulaire d'ajout d'un nouvel article, + traitement de l'envoi (POST).
 */

require 'db.php';
require 'functions.php';

$categories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY id")->fetchAll();

$erreurs = [];
$titre = '';
$contenu = '';
$categorieId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $contenu     = trim($_POST['contenu'] ?? '');
    $categorieId = (int) ($_POST['categorie'] ?? 0);

    $erreurs = validerArticle($titre, $contenu, $categorieId, $categories);

    if (empty($erreurs)) {
        $sql = "INSERT INTO Article (titre, contenu, categorie) VALUES (:titre, :contenu, :categorie)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre'     => $titre,
            'contenu'   => $contenu,
            'categorie' => $categorieId,
        ]);

        header('Location: index.php?success=created');
        exit;
    }
}

require 'header.php';
?>

    <h2 class="page-title">Ajouter un article</h2>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="error-box"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form class="article-form" action="add.php" method="post">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre) ?>" required>

        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $categorieId === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="contenu">Contenu</label>
        <textarea id="contenu" name="contenu" required><?= htmlspecialchars($contenu) ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="index.php" class="btn btn-edit">Annuler</a>
        </div>
    </form>

<?php require 'footer.php'; ?>
