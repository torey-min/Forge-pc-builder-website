<?php
// Child page: fetched by addToBuild() in js/builder.js
// Adds one component to $_SESSION['build'] and returns JSON.
include 'config.php';

$component_id = (int) ($_POST['component_id'] ?? 0);

$sql = "SELECT type, brand, name FROM components WHERE component_id = ? AND is_active = 1 LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $component_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    // Only one part per category, so the category is the key (a new CPU replaces the old CPU)
    $_SESSION['build'][$row['type']] = $component_id;

    $success = true;
    $message = $row['brand'] . " " . $row['name'] . " was added to your build.";
} else {
    $success = false;
    $message = "That component could not be found.";
}

// Key value pairs: read in javascript as data.success, data.message and data.count
echo json_encode([
    'success' => $success,
    'message' => $message,
    'count' => count($_SESSION['build']),
]);
?>
