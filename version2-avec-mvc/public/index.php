<?php
/**
 * public/index.php
 *
 * Point d'entrée UNIQUE de l'application (Front Controller).
 * Toutes les URLs passent par ce fichier, qui regarde le paramètre
 * "action" pour décider quelle méthode du Controller appeler.
 *
 * Exemples d'URLs :
 *   index.php                        -> accueil (tous les articles)
 *   index.php?action=categorie&id=1  -> articles de la catégorie 1
 *   index.php?action=show&id=3       -> détail de l'article 3
 */

require_once __DIR__ . '/../controllers/ArticleController.php';

$controller = new ArticleController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'categorie':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $controller->categorie($id);
        break;

    case 'show':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $controller->show($id);
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $controller->edit($id);
        break;

    case 'update':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $controller->update($id);
        break;

    case 'delete':
        $controller->delete();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
