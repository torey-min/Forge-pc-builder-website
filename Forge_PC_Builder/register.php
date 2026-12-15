<?php
// Child page: fetched by createUser() in js/utils.js. Returns a text message.
// Note: $username and $password are used in db_connect.php, so different names are used here.
include 'config.php';

$new_username = trim($_POST['username'] ?? '');
$new_email = trim($_POST['email'] ?? '');
$new_password = $_POST['password'] ?? '';

// Simple checks first
if ($new_username == '' || $new_email == '') {
    echo "<div class='alert error'>Fill in every box.</div>";
    exit;
}
if (strlen($new_password) < 8) {
    echo "<div class='alert error'>Choose a password with at least 8 characters.</div>";
    exit;
}
if (strpos($new_email, '@') === false) {
    echo "<div class='alert error'>Enter a valid email address.</div>";
    exit;
}

// Is the username already taken?
$username_check = 0;
$sql = "SELECT user_id FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $new_username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $username_check = 1;
}

// Is the email already used?
$email_check = 0;
$sql = "SELECT user_id FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $new_email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $email_check = 1;
}

if ($username_check != 1 && $email_check != 1) {
    // Save a hash of the password, never the password itself
    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $new_username, $new_email, $password_hash);
    $stmt->execute();

    echo "<div class='alert success'>Account created. You can now <a href='#' class='link' onclick='showLogin(); return false;'>log in</a>.</div>";
} else {
    if ($username_check == 1) {
        echo "<div class='alert error'>That username is already taken.</div>";
    }
    if ($email_check == 1) {
        echo "<div class='alert error'>That email is already registered.</div>";
    }
}
?>
