<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Afficher formulaire d'inscription
    public function showRegister() {
        require_once __DIR__ . "/../views/register.php";
    }

    // Traiter l'inscription
    public function register() {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'citoyen';

        if ($this->userModel->exists($email, $username)) {
            die("Email ou nom d'utilisateur déjà utilisé !");
        }

        // Insérer dans utilisateurs et récupérer l'ID
        $userId = $this->userModel->register([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ]);

        // Remplir la table spécifique au rôle
        if ($role === 'citoyen') {
            $this->userModel->createCitizen($userId);
        } elseif ($role === 'organisation') {
            $this->userModel->createOrganisation($userId, $username, $email);
        }

        echo "Inscription réussie ! <a href='/login'>Se connecter</a>";
    }

    // Afficher formulaire de connexion
    public function showLogin() {
        require_once __DIR__ . "/../views/login.php";
    }

    // Traiter la connexion
    public function login() {
        $emailOrUsername = $_POST['emailOrUsername'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->login($emailOrUsername, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            $_SESSION['logged_in'] = true;
            header("Location: /dashboard");
        } else {
            echo "Email / mot de passe incorrect ou compte inactif !";
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /login");
    }
}
