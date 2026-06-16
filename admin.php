<?php
include 'db.php'; // الاتصال بقاعدة البيانات
//require_once 'auth_guard.php'; // التأكد من تسجيل الدخول

// جلب بيانات المستخدم الحالي من الجلسة
$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4">
        <h1>مرحباً بك، <?php echo htmlspecialchars($username); ?></h1>
        <hr>

        <div class="row mt-4">
            <?php if ($role == 1): // الأدمن ?>
                <div class="col-md-4">
                    <div class="alert alert-primary">إدارة النظام والتحكم في الحسابات</div>
                    <a href="manage_users.php" class="btn btn-primary">قائمة المستخدمين</a>
                </div>

            <?php elseif ($role == 2): // الطبيب ?>
                <div class="col-md-4">
                    <div class="alert alert-success">مواعيد مرضاي</div>
                    <a href="doctor_appointments.php" class="btn btn-success">عرض مواعيدي</a>
                </div>

            <?php elseif ($role == 3): // الموظف ?>
                <div class="col-md-4">
                    <div class="alert alert-warning">إدارة الحجوزات اليومية</div>
                    <a href="add_appointment.php" class="btn btn-warning">تسجيل موعد جديد</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-5">
            <a href="logout.php" class="btn btn-danger">تسجيل الخروج</a>
        </div>
    </div>
</div>

</body>
</html>