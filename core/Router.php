<?php
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

class Router {
    public static function route($uri) {
        if ($uri === "/" || $uri === "/home" || $uri === "/index.php") {
            $controller = new HomeController();
            $controller->index();
        } elseif ($uri === "/register") {
            $auth = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $auth->register();
            } else {
                $auth->showRegister();
            }
        } elseif ($uri === "/login") {
            $auth = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $auth->login();
            } else {
                $auth->showLogin();
            }
        } elseif ($uri === "/logout") {
            $auth = new AuthController();
            $auth->logout();
        }elseif ($uri === "/dashboard") {
            require_once __DIR__ . "/../app/controllers/DashboardController.php";
            $dashboard = new DashboardController();
            $dashboard->index();
        }
        elseif ($uri === "/activities") {
        require_once __DIR__ . "/../app/controllers/ActivityController.php";
        $activityController = new ActivityController();
        $activityController->index();
    }

         else {
            echo "404 - Page introuvable";
        }
    }
}
