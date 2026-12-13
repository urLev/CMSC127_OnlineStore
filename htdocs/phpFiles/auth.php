<?php
    if (session_status() === PHP_SESSION_NONE){
        session_start();
    }

    function requireLogin(){
        if (!isset($_SESSION['UserID'])){
            header("Location: login.php");
            exit();
        }
    }

    function requireRole(string ...$allowedRoles){
        requireLogin();

        if(!in_array($_SESSION["Role"], $allowedRoles, true)){
            http_response_code(403);
            die("Access denied.");
        }
    }

    function hasRole(string ...$roles) {
        return isset($_SESSION["Role"]) && in_array($_SESSION["Role"], $roles, true);
    }
?>