<?php
require_once __DIR__ . "/../config/database.php";

class User {
    private $conn;
    private $table = "utilisateurs";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }
    public function getAllUsers() {
    $sql = "SELECT id, nom_utilisateur, email, role, coins_impact FROM utilisateurs";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Vérifier si l'email ou le nom d'utilisateur existe déjà
    public function exists($email, $username) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email OR nom_utilisateur = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $email, 'username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

     public function getRankingScore($userId) {
    $stmt = $this->conn->prepare("
        SELECT coins_impact + 
               (SELECT COUNT(*) FROM participations WHERE utilisateur_id = ?) AS ranking_score
        FROM utilisateurs
        WHERE id = ?
    ");
    $stmt->execute([$userId, $userId]);
    return $stmt->fetchColumn();
}
     public function getUserById($userId) {
    $stmt = $this->conn->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    // Inscription
    public function register($data) {
        $sql = "INSERT INTO {$this->table} 
                (nom_utilisateur, email, mot_de_passe, role, gouvernorat, telephone, avatar)
                VALUES (:username, :email, :password, :role, :gouvernorat, :telephone, :avatar)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => $data['role'],
            'gouvernorat' => $data['gouvernorat'] ?? null,
            'telephone' => $data['telephone'] ?? null,
            'avatar' => $data['avatar'] ?? null
        ]);
    }
    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }

    // Connexion
    public function login($emailOrUsername, $password) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE email = :email OR nom_utilisateur = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $emailOrUsername, 'username' => $emailOrUsername]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe']) && $user['est_actif']) {
            return $user;
        }
        return false;
    }

    public function createCitizen($userId) {
        $sql = "INSERT INTO citoyens (utilisateur_id, date_creation) VALUES (:user_id, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['user_id' => $userId]);
    }

    // Méthode publique pour créer une organisation
    public function createOrganisation($userId, $nom, $email) {
        $sql = "INSERT INTO organisations (utilisateur_id, nom_organisation, email_contact, date_creation)
                VALUES (:user_id, :nom, :email, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'user_id' => $userId,
            'nom' => $nom,
            'email' => $email
        ]);
    }
}
