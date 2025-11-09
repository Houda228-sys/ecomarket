<?php

require_once __DIR__ . "/../models/User.php";

class HomeController {

    public function index() {
        $user = new User();

        $users = $user->getAllUsers();

        require_once __DIR__ . "/../views/home.php";
    }
}
