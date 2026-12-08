<?php
// Child page: fetched by removeFromBuild() in js/builder.js
// Removes one category's part from $_SESSION['build'].
include 'config.php';

$type = $_POST['type'] ?? '';

if (isset($_SESSION['build'][$type])) {
    unset($_SESSION['build'][$type]);
    echo "Removed";
} else {
    echo "Nothing to remove";
}
?>
