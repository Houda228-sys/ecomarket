<?php
require_once __DIR__ . '/../models/Activity.php';

class ActivityController {
    private $activityModel;

    public function __construct() {
        $this->activityModel = new Activity();
    }

    // Affiche la liste des activités
    public function index() {
        // Récupère toutes les activités depuis le modèle
        $activities = $this->activityModel->getAllActivities();

        // Charge la vue
        require_once __DIR__ . '/../views/activities.php';
    }
}
