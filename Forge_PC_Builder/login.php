<?php
// Child page: fetched by loginUser() in js/utils.js. Returns JSON.
// Note: $username and $password are used in db_connect.php, so different names are used here.
include 'config.php';

$login_name = trim($_POST['login'] ?? '');
$login_password = $_POST['password'] ?? '';

// The user can log in with their username or their email
$sql = "SELECT user_id, username, password_hash FROM users WHERE username = ? OR email = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login_name, $login_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    // The password is hashed in the database, so password_verify is used to check it
    if (password_verify($login_password, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $row['username'];

        echo json_encode(['success' => true, 'message' => 'Login successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect password.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'That username or email is not registered.']);
}
?>
