<?php
session_start();
require_once "php/config.php";
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "restaurant") {
    header("Location: index.php");
    exit;
}

// Fetch uploaded food items for this restaurant
$stmt = $pdo->prepare("SELECT * FROM food_details WHERE restaurant_id = ? ORDER BY upload_time DESC");
$stmt->execute([$_SESSION["user_id"]]);
$food_items = $stmt->fetchAll();

// Handle marking food as collected
if (isset($_GET["mark_collected"])) {
    $food_id = $_GET["mark_collected"];
    $update_stmt = $pdo->prepare("UPDATE food_details SET status = 'collected' WHERE id = ? AND restaurant_id = ?");
    $update_stmt->execute([$food_id, $_SESSION["user_id"]]);
    header("Location: dashboard.php?success=" . urlencode("Food marked as collected!"));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Restaurant Dashboard - No Poverty</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Restaurant Dashboard</h1>
            <a href="php/logout.php"
                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">Logout</a>
        </div>
        <p class="mb-4 text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>

        <!-- Success Message -->
        <?php if (isset($_GET["success"])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                <p><?php echo htmlspecialchars($_GET["success"]); ?></p>
            </div>
        <?php endif; ?>

        <!-- Upload Food Form -->
        <div class="mb-10">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Upload Surplus Food</h2>
            <form action="php/upload_food.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="food_type" class="block text-sm font-medium text-gray-700">Food Type:</label>
                        <input type="text" id="food_type" name="food_type"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>
                    </div>
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity (kg):</label>
                        <input type="number" id="quantity" name="quantity" min="1"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>
                    </div>
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Pickup Location:</label>
                    <input type="text" id="location" name="location"
                        class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-sm font-medium text-gray-700">Latitude:</label>
                        <input type="number" step="0.00000001" id="latitude" name="latitude"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-medium text-gray-700">Longitude:</label>
                        <input type="number" step="0.00000001" id="longitude" name="longitude"
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            required>
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-green-600 text-white p-2 rounded-md hover:bg-green-700 transition">Upload
                    Food</button>
            </form>
        </div>

        <!-- Uploaded Food Table -->
        <div>
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Your Uploaded Food</h2>
            <?php if (empty($food_items)): ?>
                <p class="text-gray-500">You haven’t uploaded any food yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Food Type</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Quantity (kg)</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Location</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($food_items as $item): ?>
                                <tr class="border-t">
                                    <td class="px-4 py-2 text-gray-600"><?php echo htmlspecialchars($item["food_type"]); ?></td>
                                    <td class="px-4 py-2 text-gray-600"><?php echo $item["quantity"]; ?></td>
                                    <td class="px-4 py-2 text-gray-600"><?php echo htmlspecialchars($item["location"]); ?></td>
                                    <td class="px-4 py-2 text-gray-600">
                                        <span
                                            class="inline-block px-2 py-1 text-xs font-semibold rounded <?php echo $item["status"] === 'available' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'; ?>">
                                            <?php echo ucfirst($item["status"]); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <?php if ($item["status"] === 'available'): ?>
                                            <a href="dashboard.php?mark_collected=<?php echo $item["id"]; ?>"
                                                class="text-blue-500 hover:underline">Mark as Collected</a>
                                        <?php else: ?>
                                            <span class="text-gray-400">Collected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>