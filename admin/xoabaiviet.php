<?php
require 'connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: bangbaiviet.php?error=Không tìm thấy ID.");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM baiviet WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: bangbaiviet.php?error=Bài viết không tồn tại.");
    exit;
}

// Nếu là writer → chỉ xóa được bài mình
if ($_SESSION['role'] === 'writer' && $post['user_id'] != $_SESSION['user_id']) {
    header("Location: bangbaiviet.php?error=Bạn không có quyền xóa bài viết này.");
    exit;
}

$del = $conn->prepare("DELETE FROM baiviet WHERE id = ?");
if ($del->execute([$id])) {
    header("Location: bangbaiviet.php?success=Đã xóa bài viết.");
    exit;
} else {
    header("Location: bangbaiviet.php?error=Không thể xóa bài viết.");
    exit;
}
