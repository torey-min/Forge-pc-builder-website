<?php
// Child page: fetched by deleteBuild() in js/builder.js
// Deletes one saved build and returns JSON. Delete handler -- Min
include 'config.php';

$build_id = (int) ($_POST['build_id'] ?? 0);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first.']);
    exit;
}
$user_id = $_SESSION['user_id'];

// Check the build belongs to this user, so nobody can delete another account's build
$sql = "SELECT build_id FROM builds WHERE build_id = ? AND user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $build_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    // build_components rows are removed too (ON DELETE CASCADE in the database)
    $sql = "DELETE FROM builds WHERE build_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $build_id, $user_id);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'The build was deleted.']);
} else {
    echo json_encode(['success' => false, 'message' => 'The build could not be deleted. Refresh the page and try again.']);
}
?>
