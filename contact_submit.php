<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    try {
        // Chuẩn bị và thực thi truy vấn lưu vào DB
        $stmt = $conn->prepare("INSERT INTO lienhe (name, email, phone, message, created_at)
                                VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $phone, $message]);

        // Quay lại trang chủ và báo thành công
        header("Location: index.php?success=1");
        exit;
    } catch (PDOException $e) {
        // Nếu lỗi, quay lại và báo lỗi
        header("Location: index.php?error=1");
        exit;
    }
} else {
    // Nếu truy cập không phải POST thì quay lại
    header("Location: index.php");
    exit;
}
