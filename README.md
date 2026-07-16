# TP – Actualités Polytechniciennes (PHP + MySQL)

Ce dépôt contient **deux versions** de la même application :

- `version1-sans-mvc/` → tout le code (SQL + logique + HTML) est mélangé dans les fichiers `.php` de la page.
- `version2-avec-mvc/` → le code est séparé selon le modèle **MVC** (Model / View / Controller).

Les deux versions affichent la même page : liste des actualités, filtrage par catégorie, et page de détail d'un article, connectées à la base `mglsi_news`.

---

## 1. Pré-requis

- WAMP (Windows), MAMP (Mac) ou XAMPP, avec **PHP ≥ 7.4** et **MySQL/MariaDB**.
- L'extension PHP `pdo_mysql` activée (activée par défaut sur WAMP/XAMPP).
- L'extension PHP `mbstring` activée (activée par défaut sur WAMP/XAMPP).
- Git installé, et un compte GitHub/GitLab.

## 2. Créer la base de données

1. Démarrez WAMP/XAMPP, ouvrez **phpMyAdmin**.
2. Créez une nouvelle base (ou laissez le script le faire, il contient `CREATE DATABASE IF NOT EXISTS`).
3. Importez le fichier `mglsi_news.sql` (onglet **Importer** dans phpMyAdmin).
   ⚠️ **Important** : vérifiez que l'encodage d'import est bien **UTF-8** (case "Jeu de caractères du fichier" = `utf-8`), sinon les accents (é, è, à...) seront mal enregistrés en base.
4. Vous devez obtenir 2 tables : `Categorie` (4 lignes) et `Article` (5 lignes).

Le script SQL crée aussi un utilisateur `mglsi_user` / mot de passe `passer`. Si la ligne `GRANT` échoue (droit insuffisant sur votre WAMP), vous pouvez l'ignorer et vous connecter simplement avec l'utilisateur `root` (mot de passe vide par défaut sur WAMP/XAMPP) — c'est ce que font les fichiers de connexion fournis par défaut.

## 3. Où placer les fichiers

Copiez le dossier de la version voulue dans le dossier servi par votre serveur :

- WAMP : `C:\wamp64\www\`
- XAMPP : `C:\xampp\htdocs\`
- MAMP : `/Applications/MAMP/htdocs/`

Par exemple : `www/tp-actu-v1/` pour la version sans MVC.

## 4. Lancer l'application

- **Version sans MVC** : allez sur `http://localhost/tp-actu-v1/index.php`
- **Version MVC** : le point d'entrée unique est dans `public/`, donc allez sur `http://localhost/tp-actu-v2/public/index.php`

Si la connexion à la base échoue, vérifiez/adaptez les identifiants dans :
- `version1-sans-mvc/db.php`
- `version2-avec-mvc/config/Database.php`

---

## 5. Explication : Version 1 (sans MVC)

```
version1-sans-mvc/
├── css/style.css       -> mise en forme (repro. de la maquette)
├── db.php              -> ouvre la connexion PDO vers MySQL
├── header.php           -> HTML du haut de page (logo + menu), inclus partout
├── footer.php           -> HTML de fin de page, inclus partout
├── index.php            -> page d'accueil : requête SQL + affichage HTML mélangés
└── article.php           -> page de détail d'un article : requête SQL + HTML mélangés
```

**Principe** : chaque page PHP fait tout elle-même : elle se connecte à la base (`require 'db.php'`), écrit et exécute la requête SQL, puis génère le HTML avec le résultat, dans le même fichier. C'est simple mais peu maintenable : si vous changez la façon de récupérer les articles, il faut la changer dans chaque fichier qui en a besoin.

Navigation :
- `index.php` → tous les articles
- `index.php?categorie=1` → uniquement les articles de la catégorie 1 (Sport)
- `article.php?id=3` → détail de l'article n°3
- `add.php` → formulaire d'ajout d'un article
- `edit.php?id=3` → formulaire de modification de l'article n°3
- `delete.php` (en POST uniquement, via le bouton "Supprimer") → suppression d'un article

Le fichier `functions.php` contient la fonction `validerArticle()`, utilisée par `add.php` et `edit.php` pour vérifier que le titre et le contenu ne sont pas vides avant d'enregistrer.

---

## 6. Explication : Version 2 (avec MVC)

```
version2-avec-mvc/
├── config/Database.php          -> Model technique : connexion PDO (Singleton)
├── models/Article.php            -> Model : requêtes SQL liées aux articles
├── models/Categorie.php          -> Model : requêtes SQL liées aux catégories
├── controllers/ArticleController.php -> Controller : fait le lien Model <-> View
├── views/partials/header.php      -> Vue partielle réutilisable (haut de page)
├── views/partials/footer.php      -> Vue partielle réutilisable (bas de page)
├── views/articles/list.php         -> Vue : liste des articles
├── views/articles/show.php         -> Vue : détail d'un article
└── public/
    ├── index.php                    -> Front Controller (point d'entrée UNIQUE)
    └── css/style.css
```

**Principe MVC** :

| Couche | Rôle | Fichiers |
|---|---|---|
| **Model** | Parle à la base de données, ne connaît rien du HTML | `models/Article.php`, `models/Categorie.php` |
| **View** | Affiche le HTML, ne fait AUCUNE requête SQL | `views/articles/list.php`, `views/articles/show.php` |
| **Controller** | Reçoit la requête HTTP, appelle le Model, transmet les données à la View | `controllers/ArticleController.php` |
| **Front Controller** | Point d'entrée unique, aiguille vers la bonne méthode du Controller | `public/index.php` |

Toutes les URLs passent par `public/index.php?action=...` :

- `public/index.php` → `action=index` (par défaut) → tous les articles
- `public/index.php?action=categorie&id=1` → articles de la catégorie 1
- `public/index.php?action=show&id=3` → détail de l'article 3
- `public/index.php?action=create` (GET) → formulaire d'ajout
- `public/index.php?action=store` (POST) → traite l'ajout
- `public/index.php?action=edit&id=3` (GET) → formulaire de modification
- `public/index.php?action=update&id=3` (POST) → traite la modification
- `public/index.php?action=delete` (POST) → traite la suppression

La validation (`Article::valider()`) et les requêtes SQL (`create`, `update`, `delete`) vivent entièrement dans le Model `models/Article.php` : les Controllers et les Views n'en connaissent pas le détail, exactement comme pour la lecture.

**Pourquoi c'est mieux** : si demain vous voulez changer la requête SQL (par exemple ajouter une pagination), vous ne modifiez qu'un seul fichier (`models/Article.php`), sans toucher au HTML. Si vous voulez changer le design, vous ne touchez qu'aux `views/`. C'est la séparation des responsabilités.

---

## 7. Mettre le projet sur Git (2 versions)

Vous pouvez organiser le rendu de deux façons. Les deux sont acceptées dans la plupart des TP — vérifiez ce que demande votre enseignant. Voici la méthode recommandée avec **deux branches** dans un seul dépôt (la plus propre) :

### Option A — Un dépôt, deux branches (recommandé)

```bash
# 1. Se placer à la racine du projet (qui contient les 2 dossiers de version)
cd tp-actu

# 2. Initialiser git
git init
git add .gitignore README.md mglsi_news.sql
git commit -m "Initial commit : script SQL et README"

# 3. Créer la branche pour la version sans MVC
git checkout -b sans-mvc
git add version1-sans-mvc
git commit -m "Version sans MVC : page d'accueil, filtre par catégorie, détail article"

# 4. Revenir sur main, puis créer la branche MVC
git checkout main
git checkout -b avec-mvc
git add version2-avec-mvc
git commit -m "Version MVC : Model/View/Controller + Front Controller"

# 5. Revenir sur main et pousser toutes les branches
git checkout main
git remote add origin https://github.com/<votre-utilisateur>/<votre-repo>.git
git push -u origin main
git push -u origin sans-mvc
git push -u origin avec-mvc
```

Sur GitHub, on pourra alors basculer entre les branches `sans-mvc` et `avec-mvc` pour voir chaque version.

### Option B — Un dépôt, deux dossiers sur la branche main

Plus simple si votre enseignant veut voir les deux versions **en même temps** dans le même rendu :

```bash
cd tp-actu
git init
git add .
git commit -m "TP Actualités : version sans MVC et version MVC"
git branch -M main
git remote add origin https://github.com/<votre-utilisateur>/<votre-repo>.git
git push -u origin main
```

Dans ce cas, la structure du dépôt (avec `version1-sans-mvc/` et `version2-avec-mvc/` à la racine) sert directement de preuve de la séparation entre les deux versions.

> Choisissez l'option A si le sujet du TP demande explicitement "deux branches" ou "deux commits distincts", et l'option B si le sujet demande simplement "les deux versions dans le rendu".

---

## 8. Vérifications avant de rendre le TP

- [ ] Les accents s'affichent correctement (pas de `Ã©` à l'écran) → si problème, réimportez le `.sql` en précisant l'encodage UTF-8.
- [ ] Le menu de navigation liste bien les 4 catégories issues de la table `Categorie` (pas codées en dur dans le HTML).
- [ ] Cliquer sur une catégorie filtre bien les articles.
- [ ] Cliquer sur un titre d'article affiche bien le détail complet.
- [ ] Dans la version MVC, aucun fichier de `views/` ne contient de requête SQL, et aucun fichier de `models/` ne contient de balise HTML.
- [ ] Le `.gitignore` est présent, le `README.md` explique comment lancer chaque version.
- [ ] Les deux versions sont bien poussées sur Git (vérifiez sur github.com que les fichiers apparaissent).
- [ ] Ajouter un article fonctionne, avec message d'erreur si le titre ou le contenu est vide.
- [ ] Modifier un article pré-remplit bien le formulaire avec les valeurs actuelles.
- [ ] Supprimer un article demande une confirmation (popup JavaScript) avant suppression.
