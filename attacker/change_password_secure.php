<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "Chưa đăng nhập";
    exit;
}
$posted = $_POST['csrf_token'] ?? '';
if (empty($posted) || !hash_equals($_SESSION['csrf_token'], $posted)) {
    http_response_code(403);
    echo "
Mã thông báo CSRF không hợp lệ";
    exit;
}
$new = $_POST['password'] ?? '';
file_put_contents('last_change.txt', $_SESSION['user']." changed to: ".$new);
echo "Đã thay đổi mật khẩu an toàn cho  ".$_SESSION['user'];