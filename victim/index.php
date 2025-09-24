<?php
// trang hiển thị form đổi mật khẩu
session_start();
// Giả sử user đã đăng nhập (để demo, ta set session)
$_SESSION['user'] = 'alice';
?>
<!doctype html>
<html>
  <body>
    <h3>Đổi mật khẩu (vulnerable)</h3>
    <form action="change_password_vuln.php" method="POST">
      <input type="password" name="password" placeholder="New password">
      <button type="submit">Change password</button>
    </form>
  </body>
</html>