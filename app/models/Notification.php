<?php
require_once __DIR__ . "/../config/database.php";

class Notification {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getUserNotifications($userId) {
        // Utiliser date_creation à la place de created_at
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE utilisateur_id = ? 
            ORDER BY date_creation DESC 
            LIMIT 10
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
