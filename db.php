<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$db_user = "root";
$db_pass = "";
// تأكد من أن هذا الاسم يطابق تماماً الاسم الذي أنشأته في phpMyAdmin
$db_name = "cinp"; 

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// ضبط الترميز ليدعم اللغة العربية
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

function sanitize_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}
?>