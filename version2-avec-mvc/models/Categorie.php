<?php
/**
 * models/Categorie.php
 */

require_once __DIR__ . '/../config/Database.php';

class Categorie
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Retourne toutes les catégories (pour construire le menu de navigation).
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, libelle FROM Categorie ORDER BY id");
        return $stmt->fetchAll();
    }
}
