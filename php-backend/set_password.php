<?php
// Simple utility to set password for a user (use locally and delete after use)
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    http_response_code(403);
    echo "Forbidden\n";
    exit;
}

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if (empty($email) || empty($password)) {
        $msg = 'Email and password required.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
        $stmt->bind_param('ss', $hash, $email);
        if ($stmt->execute()) {
            $msg = 'Password updated for ' . htmlspecialchars($email);
        } else {
            $msg = 'Update failed: ' . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Set Password</title></head>
<body>
  <h2>Set password for seeded user (temporary utility)</h2>
  <?php if (!empty($msg)) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
  <form method="post">
    <label>Email: <input type="text" name="email" value="ibukun@firstgroups.com"></label><br><br>
    <label>New password: <input type="password" name="password"></label><br><br>
    <button type="submit">Set Password</button>
  </form>
  <p>Note: delete this file after use.</p>
</body>
</html>