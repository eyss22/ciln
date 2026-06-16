<?php
session_start();
include 'db.php'; // استدعاء ملف الاتصال

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // البحث عن المستخدم في قاعدة البيانات
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // التحقق من وجود المستخدم وتطابق كلمة المرور المشفرة
    if ($user && password_verify($password, $user['password'])) {
        
        // التحقق من حالة الموافقة (Pending Approval)
        if ($user['is_approved'] == 1) {
            // تسجيل البيانات في الجلسة
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            // التوجيه بناءً على الدور (Role-Based Redirection)
            if ($user['role'] == 'admin') header("Location: dashboard.php");
            elseif ($user['role'] == 'doctor') header("Location: doctor_dashboard.php");
            elseif ($user['role'] == 'receptionist') header("Location: receptionist_dashboard.php");
            exit();
        } else {
            // حساب غير مفعل
            header("Location: login.php?error=pending");
            exit();
        }
    } else {
        // اسم المستخدم أو كلمة المرور خطأ
        header("Location: login.php?error=invalid");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
