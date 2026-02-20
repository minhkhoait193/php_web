<?php
require 'connect.php';

if (!isset($_GET['id'])) {
    header("Location: bangdanhmuc.php?error=Không tìm thấy ID.");
    exit;
}

$id = $_GET['id'];

// Kiểm tra danh mục con
$checkChild = $conn->prepare("SELECT COUNT(*) FROM danhmuc_bv WHERE parent_id = ?");
$checkChild->execute([$id]);
if ($checkChild->fetchColumn() > 0) {
    header("Location: bangdanhmuc.php?error=Không thể xóa danh mục có danh mục con.");
    exit;
}

// Kiểm tra bài viết liên quan
$checkPost = $conn->prepare("SELECT COUNT(*) FROM baiviet WHERE danhmuc_id = ?");
$checkPost->execute([$id]);
if ($checkPost->fetchColumn() > 0) {
    header("Location: bangdanhmuc.php?error=Không thể xóa danh mục có bài viết liên quan.");
    exit;
}

// Xóa
$delete = $conn->prepare("DELETE FROM danhmuc_bv WHERE id = ?");
if ($delete->execute([$id])) {
    header("Location: bangdanhmuc.php?success=Đã xóa danh mục thành công.");
    exit;
} else {
    header("Location: bangdanhmuc.php?error=Lỗi khi xóa danh mục.");
    exit;
}
