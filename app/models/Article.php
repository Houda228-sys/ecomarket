<?php
require_once __DIR__ . "/../config/database.php";

class Article {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Articles achetés
    public function getPurchased($userId) {
        $stmt = $this->db->prepare("SELECT * FROM articles_purchased WHERE utilisateur_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Articles en attente / tentative d'achat
    public function getPending($userId) {
        $stmt = $this->db->prepare("SELECT * FROM articles_pending WHERE utilisateur_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

