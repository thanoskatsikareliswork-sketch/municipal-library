<?php

session_start();

function requireRole($requiredRole) {

    // Check if user is logged in
    if (!isset($_SESSION["user_id"])) {

        header("Location: ../login.php");
        exit;
    }

    // Check user permissions
    if ((int) ($_SESSION["role_id"] ?? 0) !== $requiredRole) {

        http_response_code(403);
        exit("Forbidden Action");
    }
}