<?php
// start the session
session_start();

// check if the user is logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    // check if the user is an admin
    function require_admin() {
        if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
            header("Location: index.php");
            exit();
        }
    }
}
