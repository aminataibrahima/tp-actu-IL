<?php
/**
 * controllers/ArticleController.php
 *
 * Le Controller fait le lien entre la requête HTTP (URL, $_GET),
 * les Models (récupération des données) et les Views (affichage).
 * Il ne contient AUCUNE requête SQL et AUCUN HTML.
 */

require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Categorie.php';

class ArticleController
{
    private Article $articleModel;
    private Categorie $categorieModel;

    public function __construct()
    {
        $this->articleModel   = new Article();
        $this->categorieModel = new Categorie();
    }

    /**
     * Page d'accueil : liste de tous les articles.
     */
    public function index(): void
    {
        $articles        = $this->articleModel->getAll();
        $categories       = $this->categorieModel->getAll();
        $categorieActive  = 0;

        require __DIR__ . '/../views/articles/list.php';
    }

    /**
     * Liste des articles filtrée par catégorie.
     */
    public function categorie(int $categorieId): void
    {
        $articles        = $this->articleModel->getAll($categorieId);
        $categories       = $this->categorieModel->getAll();
        $categorieActive  = $categorieId;

        require __DIR__ . '/../views/articles/list.php';
    }

    /**
     * Détail d'un article.
     */
    public function show(int $id): void
    {
        $article          = $this->articleModel->getById($id);
        $categories       = $this->categorieModel->getAll();
        $categorieActive  = 0;

        require __DIR__ . '/../views/articles/show.php';
    }

    /**
     * Affiche le formulaire d'ajout (GET).
     */
    public function create(): void
    {
        $mode            = 'create';
        $id              = 0;
        $titre           = '';
        $contenu         = '';
        $categorieId     = 0;
        $erreurs         = [];
        $categories      = $this->categorieModel->getAll();
        $categorieActive = 0;

        require __DIR__ . '/../views/articles/form.php';
    }

    /**
     * Traite l'envoi du formulaire d'ajout (POST).
     */
    public function store(): void
    {
        $categories  = $this->categorieModel->getAll();
        $titre       = trim($_POST['titre'] ?? '');
        $contenu     = trim($_POST['contenu'] ?? '');
        $categorieId = (int) ($_POST['categorie'] ?? 0);

        $erreurs = $this->articleModel->valider($titre, $contenu, $categorieId, $categories);

        if (empty($erreurs)) {
            $this->articleModel->create($titre, $contenu, $categorieId);
            header('Location: index.php?success=created');
            exit;
        }

        // En cas d'erreur, on réaffiche le formulaire avec les valeurs saisies
        $mode            = 'create';
        $id              = 0;
        $categorieActive = 0;
        require __DIR__ . '/../views/articles/form.php';
    }

    /**
     * Affiche le formulaire de modification (GET).
     */
    public function edit(int $id): void
    {
        $article = $this->articleModel->getById($id);

        if (!$article) {
            header('Location: index.php');
            exit;
        }

        $mode            = 'edit';
        $titre           = $article['titre'];
        $contenu         = $article['contenu'];
        $categorieId     = (int) $article['categorieId'];
        $categories      = $this->categorieModel->getAll();
        $categorieActive = 0;
        $erreurs         = [];

        require __DIR__ . '/../views/articles/form.php';
    }

    /**
     * Traite l'envoi du formulaire de modification (POST).
     */
    public function update(int $id): void
    {
        $categories  = $this->categorieModel->getAll();
        $titre       = trim($_POST['titre'] ?? '');
        $contenu     = trim($_POST['contenu'] ?? '');
        $categorieId = (int) ($_POST['categorie'] ?? 0);

        $erreurs = $this->articleModel->valider($titre, $contenu, $categorieId, $categories);

        if (empty($erreurs)) {
            $this->articleModel->update($id, $titre, $contenu, $categorieId);
            header('Location: index.php?success=updated');
            exit;
        }

        $mode            = 'edit';
        $categorieActive = 0;
        require __DIR__ . '/../views/articles/form.php';
    }

    /**
     * Supprime un article (POST) puis redirige vers l'accueil.
     */
    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->articleModel->delete($id);
        }

        header('Location: index.php');
        exit;
    }
}
