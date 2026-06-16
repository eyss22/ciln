<?php
session_start();
include 'db.php'; // تأكد أن هذا الملف يحتوي على اتصال PDO الخاص بك

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // البحث عن المستخدم
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // التحقق من كلمة المرور (يفضل استخدام password_verify إذا كنت تستخدم password_hash)
    if ($user && $password == $user['password']) {
        
        // شرط الموافقة: هل وافق الأدمن على هذا الحساب؟
        if ($user['is_approved'] == 1) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            
            // التوجيه حسب الدور
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "حسابك قيد الانتظار لموافقة الأدمن.";
        }
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 400px;">
        <h3 class="text-center">تسجيل الدخول</h3>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label>اسم المستخدم</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">دخول</button>
        </form>
        <p class="mt-3 text-center"><a href="index.php">العودة للرئيسية</a></p>
    </div>
</div>

</body>
</html>