<?php
session_start();
$_SESSION['user'] = 'alice';
// tạo CSRF token (nếu chưa có)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];
?>
<!doctype html>
<html>
  <body>
    <h3>Đổi mật khẩu (secure)</h3>
    <form action="change_password_secure.php" method="POST">
      <input type="password" name="password" placeholder="New password">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
      <button type="submit">Change password</button>
    </form>
  </body>
</html>