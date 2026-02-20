<?php
session_start();
require 'connect.php';

if ($_SESSION['role'] !== 'admin') {
    die("Bạn không có quyền thực hiện hành động này.");
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: users_list.php?success=✅ Đã xóa người dùng thành công");
    } catch (PDOException $e) {
        header("Location: users_list.php?error=❌ Xóa người dùng thất bại: " . urlencode($e->getMessage()));
    }
} else {
    header("Location: users_list.php?error=❌ Không xác định người dùng để xóa");
}
exit;
?>
