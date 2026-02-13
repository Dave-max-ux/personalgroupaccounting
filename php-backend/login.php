<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../web/index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - First Groups Accounting</title>
  <link rel="stylesheet" href="../web/assets/css/style.css">
  <style>/* minimal inline styles for the login form */
    .login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f3f4f6}
    .login-box{background:#fff;padding:24px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08);width:360px}
    label{display:block;margin-bottom:8px;font-weight:600}
    input[type=text],input[type=password]{width:100%;padding:10px;margin-bottom:12px;border:1px solid #e5e7eb;border-radius:6px}
    button{width:100%;padding:10px;background:#4f46e5;color:#fff;border:0;border-radius:6px}
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-box">
      <h2 style="margin-top:0;margin-bottom:12px">Sign in</h2>
      <form method="post" action="login_process.php">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Sign in</button>
      </form>
      <p style="font-size:13px;margin-top:12px;color:#6b7280">Use the seeded account: ibukun@firstgroups.com (change password after import)</p>
    </div>
  </div>
</body>
</html>