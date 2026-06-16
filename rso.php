<?php
require_once 'db.php';
session_start();

// حماية الصفحة: التأكد أن المستخدم موظف (أو أدمن)
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 3 && $_SESSION['role'] != 1)) {
    header("Location: login.php");
    exit();
}

// جلب المواعيد المعلقة فقط
$sql = "SELECT a.id, p.full_name, p.phone, a.status 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.status = 'pending'";
$result = $conn->query($sql);
?>

<div class="container mt-5">
    <h2>المواعيد الجديدة المعلقة</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>اسم المريض</th>
                <th>رقم الجوال</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td>
                    <form action="confirm_appointment.php" method="POST">
                        <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn btn-success btn-sm">تأكيد الحجز</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
