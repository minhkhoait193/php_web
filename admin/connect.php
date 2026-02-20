<?php
$host = 'localhost';
$db   = 'quanlyweb_anviet';
$user = 'webuser';
$pass = '123456';
$charset = 'utf8mb4';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    // Thiết lập chế độ lỗi cho PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "❌ Lỗi kết nối: " . $e->getMessage();
}
?>
