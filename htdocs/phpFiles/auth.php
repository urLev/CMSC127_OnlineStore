<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    function requireLogin(): void {
        if (!isset($_SESSION['UserID'])) {
            header("Location: /login.php");   // see note 1
            exit();
        }
    }

    function requireRole(string ...$allowedRoles): void {
        requireLogin();

        $role = $_SESSION["Role"] ?? "";      // see note 2

        if (!in_array($role, $allowedRoles, true)) {
            http_response_code(403);
            die("Access denied.");
        }
    }

    function hasRole(string ...$roles): bool {
        return isset($_SESSION["Role"]) && in_array($_SESSION["Role"], $roles, true);
    }