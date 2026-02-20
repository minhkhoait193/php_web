<?php
require 'connect.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Bạn không có quyền xóa liên hệ.");
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM lienhe WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: lienhe_list.php?success=✅ Đã xóa liên hệ.");
        exit;
    } catch (PDOException $e) {
        header("Location: lienhe_list.php?error=❌ Không thể xóa: " . urlencode($e->getMessage()));
        exit;
    }
} else {
    header("Location: lienhe_list.php?error=❌ Không xác định ID liên hệ.");
    exit;
}
