<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/db.php';

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Email and password are required.';
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare('SELECT id, password, name FROM users WHERE email = ? LIMIT 1');
if (!$stmt) {
    error_log('Prepare failed: ' . $conn->error);
    die('Database error');
}
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id, $hash, $name);
if ($stmt->fetch()) {
    // If password column is empty (legacy), reject
    if (empty($hash)) {
        $_SESSION['login_error'] = 'No password set for this account.';
        header('Location: login.php');
        exit;
    }

    if (password_verify($password, $hash)) {
        // Successful login
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        header('Location: ../web/index.php');
        exit;
    } else {
        $_SESSION['login_error'] = 'Invalid credentials.';
        header('Location: login.php');
        exit;
    }
} else {
    $_SESSION['login_error'] = 'Invalid credentials.';
    header('Location: login.php');
    exit;
}

$stmt->close();
$conn->close();
?>