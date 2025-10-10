<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_type = $_POST["food_type"];
    $quantity = $_POST["quantity"];
    $location = $_POST["location"];
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];
    $restaurant_id = $_SESSION["user_id"];

    $stmt = $pdo->prepare("INSERT INTO food_details (restaurant_id, food_type, quantity, location, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$restaurant_id, $food_type, $quantity, $location, $latitude, $longitude]);

    header("Location: dashboard.php?success=" . urlencode("Food uploaded successfully!"));
    exit;
}

?>
