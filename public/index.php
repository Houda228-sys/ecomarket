

<?php
session_start(); // Une seule fois au début
$uri = strtok($_SERVER["REQUEST_URI"], '?');
require_once __DIR__ . "/../core/Router.php";
Router::route($uri);
