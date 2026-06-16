<?php
session_start();
include 'db.php';
$message = "";

// معالجة الحجز الهجين عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    $full_name = htmlspecialchars($_POST['full_name']);
    $id_number = htmlspecialchars($_POST['id_number']);
    $phone     = htmlspecialchars($_POST['phone']);

    // إدخال بيانات المريض ثم الموعد
// 1. إدخال بيانات المريض
$stmt1 = $conn->prepare("INSERT INTO patients (full_name, id_number, phone) VALUES (?, ?, ?)");
$stmt1->bind_param("sss", $full_name, $id_number, $phone);
$stmt1->execute();

// 2. الحصول على رقم المريض الذي تم إضافته
$patient_id = $conn->insert_id;

// 3. إدخال الموعد
$stmt2 = $conn->prepare("INSERT INTO appointments (patient_id, status) VALUES (?, 'pending')");
$stmt2->bind_param("i", $patient_id);
$stmt2->execute();
    $message = "<div class='alert alert-success mt-3'>تم تسجيل موعدك بنجاح، سيقوم موظف الاستقبال بالتواصل معك للتأكيد.</div>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مجمع العيادات الطبية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">عياداتنا</a>
        <div class="d-flex">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary">لوحة التحكم</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">تسجيل الدخول</a>
                <a href="sinup.php" class="btn btn-warning">إنشاء حساب</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>مرحباً بك في مجمع العيادات الخاص</h1>
        <p class="lead">خدمات طبية متميزة.. احجز موعدك الآن بكل سهولة.</p>
    </div>

    <?php echo $message; ?>

    <div class="card shadow-sm p-4 mx-auto" style="max-width: 500px;">
        <h4 class="mb-3 text-center">احجز موعدك الآن</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">رقم الهوية</label>
                <input type="text" name="id_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">رقم الجوال</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <button type="submit" name="submit_booking" class="btn btn-success w-100">تأكيد الحجز</button>
        </form>
    </div>
</div>

</body>
</html>