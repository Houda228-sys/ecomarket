<?php


require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Activity.php";
require_once __DIR__ . "/../models/Article.php";
require_once __DIR__ . "/../models/Notification.php";

class DashboardController {

    public function index() {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: /login");
            exit;
        }

        $user = $_SESSION['user'];

        $userModel = new User();
        $activityModel = new Activity();
        $articleModel = new Article();
        $notificationModel = new Notification();

        // Profil
        $profile = $userModel->getUserById($user['id']);

        // Statistiques
        $stats = [
            'activities_participated' => $activityModel->countUserActivities($user['id']),
            'odd_contributed' => $activityModel->countUserODDs($user['id']),
            'projects_completed' => $activityModel->countUserCompletedProjects($user['id']),
            'ranking_score' => $userModel->getRankingScore($user['id'])
        ];

        // Articles
        $articles_purchased = $articleModel->getPurchased($user['id']);
        $articles_pending = $articleModel->getPending($user['id']);

        // Notifications
        $notifications = $notificationModel->getUserNotifications($user['id']);

        // Vue
        require_once __DIR__ . "/../views/dashboard.php";
    }
}
