<?php
session_start();
require_once "php/config.php";
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "distributor") {
    header("Location: index.php");
    exit;
}

// Fetch food items (default to available only)
$status_filter = isset($_GET["show_collected"]) && $_GET["show_collected"] === "1" ? "" : "WHERE f.status = 'available'";
$stmt = $pdo->prepare("SELECT f.*, u.username FROM food_details f JOIN users u ON f.restaurant_id = u.id $status_filter ORDER BY f.upload_time DESC");
$stmt->execute();
$food_items = $stmt->fetchAll();

// Handle marking food as collected
if (isset($_GET["mark_collected"])) {
    $food_id = $_GET["mark_collected"];
    $update_stmt = $pdo->prepare("UPDATE food_details SET status = 'collected' WHERE id = ?");
    $update_stmt->execute([$food_id]);
    header("Location: food_map.php" . (isset($_GET["show_collected"]) ? "?show_collected=1" : ""));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Food Distribution - No Poverty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Food Distribution Dashboard</h1>
            <a href="php/logout.php"
                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">Logout</a>
        </div>
        <p class="mb-4 text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>

        <!-- Filter Toggle -->
        <div class="mb-6 flex items-center space-x-4">
            <span class="text-sm font-medium text-gray-700">Show:</span>
            <a href="food_map.php"
                class="px-3 py-1 rounded-md <?php echo !isset($_GET["show_collected"]) ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'; ?> hover:bg-green-700 hover:text-white transition">Available
                Only</a>
            <a href="food_map.php?show_collected=1"
                class="px-3 py-1 rounded-md <?php echo isset($_GET["show_collected"]) ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'; ?> hover:bg-green-700 hover:text-white transition">All
                (Including Collected)</a>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Food List -->
            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Available Food</h2>
                <?php if (empty($food_items)): ?>
                    <p class="text-gray-500">No food items available at the moment.</p>
                <?php else: ?>
                    <ul class="space-y-3">
                        <?php foreach ($food_items as $item): ?>
                            <li class="p-4 bg-gray-50 rounded-md flex justify-between items-center">
                                <div>
                                    <strong class="text-gray-800"><?php echo htmlspecialchars($item["food_type"]); ?></strong>
                                    - <?php echo $item["quantity"]; ?>kg
                                    - <?php echo htmlspecialchars($item["location"]); ?>
                                    <span
                                        class="inline-block px-2 py-1 text-xs font-semibold rounded <?php echo $item["status"] === 'available' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'; ?>">
                                        <?php echo ucfirst($item["status"]); ?>
                                    </span>
                                    <br>
                                    <span class="text-sm text-gray-600">Uploaded by:
                                        <?php echo htmlspecialchars($item["username"]); ?></span>
                                </div>
                                <?php if ($item["status"] === 'available'): ?>
                                    <a href="food_map.php?mark_collected=<?php echo $item["id"]; ?><?php echo isset($_GET["show_collected"]) ? '&show_collected=1' : ''; ?>"
                                        class="text-blue-500 hover:underline">Mark as Collected</a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Map Section -->
            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Pickup Locations</h2>
                <div id="map" class="h-96 w-full rounded-md border border-gray-200"></div>
                <!-- Map Legend -->
                <div class="mt-2 flex space-x-4 text-sm text-gray-600">
                    <div><span class="inline-block w-3 h-3 bg-yellow-400 rounded-full mr-1"></span> Available</div>
                    <div><span class="inline-block w-3 h-3 bg-green-400 rounded-full mr-1"></span> Collected</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pass food items to JavaScript and initialize Leaflet map -->
    <script>
        let foodLocations = <?php echo json_encode($food_items); ?>;

        // Initialize Leaflet map
        const map = L.map('map').setView(
            foodLocations.length > 0 ? [parseFloat(foodLocations[0].latitude), parseFloat(foodLocations[0].longitude)] : [37.7749, -122.4194],
            10
        );

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Add markers
        foodLocations.forEach(food => {
            const markerColor = food.status === 'available' ? 'yellow' : 'green';
            const marker = L.circleMarker([parseFloat(food.latitude), parseFloat(food.longitude)], {
                color: markerColor,
                radius: 8,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup(`
                <h3>${food.food_type}</h3>
                <p>Quantity: ${food.quantity}kg</p>
                <p>Location: ${food.location}</p>
                <p>Status: ${food.status.charAt(0).toUpperCase() + food.status.slice(1)}</p>
                <p>Uploaded by: ${food.username}</p>
            `);
        });
    </script>
</body>

</html>
