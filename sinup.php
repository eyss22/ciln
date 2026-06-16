<?php
include 'db.php'; // تأكد من وجود ملف الاتصال

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    // تشفير كلمة المرور (معيار أمني مطلوب)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // طبيب أو موظف

    // 1. التحقق من عدم تكرار اسم المستخدم
    $check = $conn->pdo->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$username]);
    
    if ($check->rowCount() > 0) {
        $message = "<div class='alert alert-danger'>اسم المستخدم هذا مستخدم بالفعل، يرجى اختيار اسم آخر.</div>";
    } else {
        // 2. إدخال الحساب مع جعل is_approved = 0 (معلق)
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, is_approved) VALUES (?, ?, ?, 0)");
        
        if ($stmt->execute([$username, $password, $role])) {
            $message = "<div class='alert alert-success'>تم إرسال طلبك بنجاح! حسابك بانتظار موافقة الأدمن لتتمكن من تسجيل الدخول.</div>";
        } else {
            $message = "<div class='alert alert-danger'>حدث خطأ في التسجيل.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 400px;">
        <h3 class="text-center">إنشاء حساب جديد</h3>
        <p class="text-muted text-center">سيتم تفعيل حسابك بعد مراجعة الأدمن</p>
        <?php echo $message; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label>اسم المستخدم</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>نوع الحساب</label>
                <select name="role" class="form-select">
                    <option value="doctor">طبيب</option>
                    <option value="receptionist">موظف استقبال</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">إرسال طلب التسجيل</button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php">لديك حساب مفعل؟ تسجيل الدخول</a>
        </div>
    </div>
</div>
</body>
</html>
