<?php
/**
 * delete.php
 * Traite la suppression d'un article. N'affiche aucune page :
 * reçoit un POST (depuis le bouton "Supprimer"), supprime, puis redirige.
 */

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM Article WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}

header('Location: index.php');
exit;
