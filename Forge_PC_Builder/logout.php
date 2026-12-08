<?php
include 'config.php';

// Clear everything in the session (user and current build)
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
?>
