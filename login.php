<?php
session_start();
require_once "config.php";

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] === "restaurant") {
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../food_map.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Basic input validation
    if (empty($username) || empty($password)) {
        // Redirect back to login page with an error
        header("Location: ../index.html?error=" . urlencode("Please enter both username and password."));
        exit;
    }

    try {
        // Prepare and execute the query to fetch user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify user and password
        if ($user && password_verify($password, $user["password"])) {
            // Set session variables
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // Redirect based on role
            if ($user["role"] === "restaurant") {
                header("Location: ../dashboard.php");
            } else {
                header("Location: ../food_map.php");
            }
            exit;
        } else {
            // Redirect back with error
            header("Location: ../index.html?error=" . urlencode("Invalid username or password."));
            exit;
        }
    } catch (PDOException $e) {
        // Redirect back with database error
        header("Location: ../index.html?error=" . urlencode("Database error: " . $e->getMessage()));
        exit;
    }
} else {
    // If accessed directly, redirect to login page
    header("Location: ../index.html");
    exit;
}
?>