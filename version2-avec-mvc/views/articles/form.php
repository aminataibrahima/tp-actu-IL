<?php
/**
 * views/articles/form.php
 *
 * Vue réutilisée à la fois pour l'ajout et la modification d'un article.
 * Variables attendues (préparées par le Controller) :
 *   - $mode          : 'create' ou 'edit'
 *   - $id            : id de l'article (0 si création)
 *   - $titre, $contenu, $categorieId : valeurs à pré-remplir
 *   - $categories    : liste des catégories pour le <select>
 *   - $erreurs       : tableau d'erreurs de validation
 */
require __DIR__ . '/../partials/header.php';

$titreAction = $mode === 'edit' ? "Modifier l'article" : "Ajouter un article";
$actionUrl   = $mode === 'edit' ? "index.php?action=update&id={$id}" : "index.php?action=store";
?>

    <h2 class="page-title"><?= htmlspecialchars($titreAction) ?></h2>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="error-box"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <form class="article-form" action="<?= htmlspecialchars($actionUrl) ?>" method="post">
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
            <button type="submit" class="btn btn-primary">
                <?= $mode === 'edit' ? 'Mettre à jour' : 'Enregistrer' ?>
            </button>
            <a href="index.php" class="btn btn-edit">Annuler</a>
        </div>
    </form>

<?php require __DIR__ . '/../partials/footer.php'; ?>
