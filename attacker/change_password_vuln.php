<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "Chưa đăng nhập";
    exit;
}
$new = $_POST['password'] ?? '';
// Ở đây giả lập cập nhật mật khẩu: in ra thay vì ghi DB
file_put_contents('last_change.txt', $_SESSION['user']." changed to: ".$new);
echo "Đã thay đổi mật khẩu cho".$_SESSION['user'];