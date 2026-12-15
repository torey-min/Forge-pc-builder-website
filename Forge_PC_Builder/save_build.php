<?php
// Saves the current build (from $_SESSION['build']) to the builds and build_components tables
include 'config.php';

// Must be logged in, and the build must have something in it
if (!isset($_SESSION['user_id'])) {
    header('Location: builder.php');
    exit;
}
if (count($_SESSION['build']) == 0) {
    header('Location: builder.php');
    exit;
}

$build_name = trim($_POST['name'] ?? '');
if ($build_name == '') {
    $build_name = 'My PC Build';
}
$user_id = $_SESSION['user_id'];

// 1. Add the build
$sql = "INSERT INTO builds (user_id, name) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $build_name);
$stmt->execute();

// The id MySQL gave the new build
$build_id = $conn->insert_id;

// 2. Add each component in the build
$sql = "INSERT INTO build_components (build_id, component_id, quantity) VALUES (?, ?, 1)";
$stmt = $conn->prepare($sql);
foreach ($_SESSION['build'] as $type => $component_id) {
    $stmt->bind_param("ii", $build_id, $component_id);
    $stmt->execute();
}

// Empty the current build, and go to My Builds
$_SESSION['build'] = [];
header('Location: my_builds.php?saved=1');
exit;
?>
