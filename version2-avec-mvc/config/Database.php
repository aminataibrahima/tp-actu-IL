<?php
/**
 * config/Database.php
 *
 * Classe responsable UNIQUEMENT de la connexion à la base de données.
 * En MVC, la logique de connexion ne doit pas se mélanger avec les
 * Models (qui l'utilisent) ni avec les Controllers.
 *
 * On utilise le pattern Singleton pour n'ouvrir qu'une seule connexion
 * PDO pendant toute l'exécution de la requête HTTP.
 */

class Database
{
    private static ?PDO $instance = null;

    // --- Paramètres de connexion ---
    private static string $host   = 'localhost';
    private static string $dbname = 'mglsi_news';
    private static string $user   = 'root';
    private static string $pass   = '';

    // Si vous préférez utiliser l'utilisateur créé par le script SQL :
    // private static string $user = 'mglsi_user';
    // private static string $pass = 'passer';

    /**
     * Retourne l'unique instance PDO (la crée si elle n'existe pas encore).
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                    self::$user,
                    self::$pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<div class="error-box">Erreur de connexion à la base de données : '
                    . htmlspecialchars($e->getMessage()) . '</div>');
            }
        }

        return self::$instance;
    }
}
