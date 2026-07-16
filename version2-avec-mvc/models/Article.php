<?php
/**
 * models/Article.php
 *
 * Le Model est la SEULE couche qui parle à la base de données.
 * Il ne connaît rien du HTML ni de la requête HTTP ($_GET, etc.) :
 * il reçoit des paramètres simples et renvoie des tableaux de données.
 */

require_once __DIR__ . '/../config/Database.php';

class Article
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Retourne tous les articles, éventuellement filtrés par catégorie.
     * @param int $categorieId 0 = pas de filtre (tous les articles)
     */
    public function getAll(int $categorieId = 0): array
    {
        if ($categorieId > 0) {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
                    FROM Article a
                    INNER JOIN Categorie c ON a.categorie = c.id
                    WHERE a.categorie = :categorieId
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['categorieId' => $categorieId]);
        } else {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
                    FROM Article a
                    INNER JOIN Categorie c ON a.categorie = c.id
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->pdo->query($sql);
        }

        return $stmt->fetchAll();
    }

    /**
     * Retourne un article précis (par id), ou null s'il n'existe pas.
     */
    public function getById(int $id): ?array
    {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification,
                       a.categorie AS categorieId, c.libelle AS categorie
                FROM Article a
                INNER JOIN Categorie c ON a.categorie = c.id
                WHERE a.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Insère un nouvel article. Retourne l'id créé.
     */
    public function create(string $titre, string $contenu, int $categorieId): int
    {
        $sql = "INSERT INTO Article (titre, contenu, categorie) VALUES (:titre, :contenu, :categorie)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'titre'     => $titre,
            'contenu'   => $contenu,
            'categorie' => $categorieId,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Met à jour un article existant.
     */
    public function update(int $id, string $titre, string $contenu, int $categorieId): void
    {
        $sql = "UPDATE Article
                SET titre = :titre, contenu = :contenu, categorie = :categorie, dateModification = NOW()
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'titre'     => $titre,
            'contenu'   => $contenu,
            'categorie' => $categorieId,
            'id'        => $id,
        ]);
    }

    /**
     * Supprime un article.
     */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Article WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Valide les données d'un formulaire article.
     * Retourne un tableau d'erreurs (vide si tout est valide).
     */
    public function valider(string $titre, string $contenu, int $categorieId, array $categoriesValides): array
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
        if (!in_array($categorieId, $idsValides, true)) {
            $erreurs[] = "Veuillez choisir une catégorie valide.";
        }

        return $erreurs;
    }
}
