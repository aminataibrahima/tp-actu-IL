<?php
/**
 * db.php
 * Connexion à la base de données mglsi_news avec PDO.
 * Ce fichier est inclus (require) par toutes les pages qui ont besoin
 * d'accéder à la base de données.
 */

// --- Paramètres de connexion ---
// Adaptez ces valeurs à votre environnement (WAMP/XAMPP/MAMP).
$host   = 'localhost';
$dbname = 'mglsi_news';
$user   = 'root';        // sur WAMP/XAMPP, l'utilisateur par défaut est "root"
$pass   = '';             // mot de passe vide par défaut sur WAMP/XAMPP

// Si vous utilisez l'utilisateur créé dans le script SQL (mglsi_user),
// remplacez les deux lignes ci-dessus par :
// $user = 'mglsi_user';
// $pass = 'passer';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // On arrête tout proprement si la connexion échoue
    die('<div class="error-box">Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()) . '</div>');
}
