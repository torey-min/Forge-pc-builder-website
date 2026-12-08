<?php
// Every page needs the session (logged in user and current build)
session_start();

include 'db_connect.php';

// Start with an empty build if there isn't one yet
if (!isset($_SESSION['build'])) {
    $_SESSION['build'] = [];
}

// Colour theme is stored in a cookie so it stays after the browser is closed
// If the cookie isn't set, use the light theme
$theme = $_COOKIE['theme'] ?? 'light';
if ($theme != 'dark') {
    $theme = 'light';
}

// Each category and the page that shows it
$categories = [
    'CPU' => 'cpu.php',
    'Motherboard' => 'motherboard.php',
    'GPU' => 'gpu.php',
    'RAM' => 'ram.php',
    'Storage' => 'storage.php',
    'PSU' => 'psu.php',
    'Case' => 'case.php',
];
?>
