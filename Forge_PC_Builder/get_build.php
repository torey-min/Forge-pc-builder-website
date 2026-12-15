<?php
// Child page: fetched by updateBuild() in js/builder.js
// Echoes the current build (from $_SESSION['build']) as a table, with the total price.
include 'config.php';

if (count($_SESSION['build']) == 0) {
    echo "<div class='empty'>Your build is empty. Pick a category to begin.</div>";
    exit;
}

$sql = "SELECT brand, name, price FROM components WHERE component_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);

$total = 0;
echo "<table class='table'>";
echo "<thead><tr><th>Category</th><th>Component</th><th>Price</th><th></th></tr></thead>";
echo "<tbody>";

// Go through the categories in order, and show the part chosen for each one
foreach ($categories as $type => $url) {
    if (!isset($_SESSION['build'][$type])) {
        continue;
    }

    $component_id = $_SESSION['build'][$type];
    $stmt->bind_param("i", $component_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $total = $total + $row['price'];

        echo "<tr>";
        echo "<td>" . $type . "</td>";
        echo "<td>" . htmlspecialchars($row['brand'] . " " . $row['name']) . "</td>";
        echo "<td>€" . number_format($row['price'], 2) . "</td>";
        echo "<td><button class='remove' type='button' onclick=\"removeFromBuild('" . $type . "')\">Remove</button></td>";
        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";
echo "<p><strong>Total: €" . number_format($total, 2) . "</strong></p>";

// Form to save the build (posts to save_build.php)
echo "<form method='post' action='save_build.php' class='save-form'>";
echo "<label>Build name <input name='name' required maxlength='120' placeholder='e.g. 1440p Gaming PC'></label>";

if (isset($_SESSION['user_id'])) {
    echo "<button class='primary' type='submit'>Save build to My Builds</button>";
} else {
    echo "<p class='note'>To save builds to your account, <a href='#' class='link' onclick='showLogin(); return false;'>log in or create an account</a>.</p>";
    echo "<button class='primary' type='submit' disabled>Save build to My Builds</button>";
}
echo "</form>";
?>
