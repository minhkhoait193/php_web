
<?php
session_start();

// Nếu đã đăng nhập
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Nếu chưa đăng nhập
header("Location: login.php");
exit;
?>
