<?php
/**
 * functions.php
 * Petites fonctions utilitaires réutilisées par plusieurs pages
 * (validation simple du formulaire article).
 */

/**
 * Valide les données d'un formulaire article.
 * Retourne un tableau d'erreurs (vide si tout est valide).
 */
function validerArticle(string $titre, string $contenu, int $categorie, array $categoriesValides): array
{
    $erreurs = [];

    if (trim($titre) === '') {
        $erreurs[] = "Le titre est obligatoire.";
    } elseif (mb_strlen($titre) > 255) {
        $erreurs[] = "Le titre ne doit pas dépasser 255 caractères.";
    }

    if (trim($contenu) === '') {
        $erreurs[] = "Le contenu est obligatoire.";
    }

    $idsValides = array_column($categoriesValides, 'id');
    if (!in_array($categorie, $idsValides, true)) {
        $erreurs[] = "Veuillez choisir une catégorie valide.";
    }

    return $erreurs;
}
