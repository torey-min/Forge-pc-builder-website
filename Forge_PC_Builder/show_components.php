<?php
// Child page: fetched by showComponents() in js/builder.js
// It receives the filter form data, and echoes the matching components as HTML.
include 'config.php';

$category = $_POST['category'] ?? '';
if (!isset($categories[$category])) {
    echo "<div class='empty'>Unknown category.</div>";
    exit;
}
include 'category_settings.php';

// The ticked brand checkboxes arrive as an array
$brands = $_POST['brand'] ?? [];
if (count($brands) == 0) {
    echo "<div class='empty'>Tick at least one brand to see components.</div>";
    exit;
}

// Columns to select: the basic component columns, plus every spec column for this category
$columns = "c.component_id, c.type, c.brand, c.name, c.price";
foreach ($dropdowns as $field => $label) {
    $columns .= ", s.$field";
}
foreach ($sliders as $field => $label) {
    $columns .= ", s.$field";
}

// Join the specs table (c = components, s = specs). Case has no specs table.
$sql = "SELECT $columns FROM components c";
if ($spec_table != '') {
    $sql .= " JOIN $spec_table s ON s.component_id = c.component_id";
}

// Build up the WHERE clause. Each ? is filled in from $params when the statement runs.
$sql .= " WHERE c.type = ? AND c.is_active = 1";
$params = [$category];

// Brands: c.brand IN (?, ?, ?)
$brand_marks = "";
foreach ($brands as $brand) {
    if ($brand_marks != "") {
        $brand_marks .= ", ";
    }
    $brand_marks .= "?";
    $params[] = $brand;
}
$sql .= " AND c.brand IN ($brand_marks)";

// Dropdowns: only add a clause if something other than "Any" was chosen
foreach ($dropdowns as $field => $label) {
    $value = $_POST[$field] ?? '';
    if ($value != '') {
        $sql .= " AND s.$field = ?";
        $params[] = $value;
    }
}

// Sliders: only add a clause if the minimum is above 0
foreach ($sliders as $field => $label) {
    $minimum = $_POST['min_' . $field] ?? 0;
    if (is_numeric($minimum) && $minimum > 0) {
        $sql .= " AND s.$field >= ?";
        $params[] = $minimum;
    }
}

$max_price = $_POST['max_price'] ?? '';
if (is_numeric($max_price)) {
    $sql .= " AND c.price <= ?";
    $params[] = $max_price;
}

$sort = $_POST['sort'] ?? '';
if ($sort == 'low') {
    $sql .= " ORDER BY c.price ASC";
} elseif ($sort == 'high') {
    $sql .= " ORDER BY c.price DESC";
} else {
    $sql .= " ORDER BY c.brand ASC, c.name ASC";
}

// Prepared statement, to avoid SQL injection.
// The number of ? changes with the filters, so the values are passed to execute() as an array.
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$result = $stmt->get_result();

$count = $result->num_rows;
echo "<div class='results'>";
echo "<strong>" . $category . " options</strong>";
echo "<span>" . $count . ($count == 1 ? " result" : " results") . "</span>";
echo "</div>";

if ($count == 0) {
    echo "<div class='empty'>No components match. Try changing the filters.</div>";
    exit;
}

echo "<div class='product-grid'>";
while ($row = $result->fetch_assoc()) {
    // Make a line of specs, e.g. "Socket: AM4 · Cores: 6"
    $spec_text = "";
    foreach ($dropdowns + $sliders as $field => $label) {
        if ($spec_text != "") {
            $spec_text .= " · ";
        }
        $spec_text .= $label . ": " . $row[$field];
    }
    if ($spec_text == "") {
        $spec_text = "General component listing";
    }

    echo "<article class='product'>";
    echo "  <div>";
    echo "    <h3>" . htmlspecialchars($row['brand'] . " " . $row['name']) . "</h3>";
    echo "    <p>" . $row['type'] . " · <span class='specs'>" . htmlspecialchars($spec_text) . "</span></p>";
    echo "  </div>";
    echo "  <div class='price'>";
    echo "    €" . number_format($row['price'], 2);
    echo "    <button class='primary' type='button' onclick='addToBuild(" . $row['component_id'] . ")'>Add to build</button>";
    echo "  </div>";
    echo "</article>";
}
echo "</div>";
?>
