<?php
require_once 'includes/header.php';

// Get student ID from URL
if (!isset($_GET['student_id'])) {
    redirect('app/views/parent/dashboard.php?error=No student selected');
    exit;
}
$student_id = $_GET['student_id'];

// Fetch student details to ensure parent has access and to display info
$parent_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT s.*, c.name as class_name FROM students s
    JOIN parents p ON s.parent_id = p.id
    LEFT JOIN classes c ON s.class_id = c.id
    WHERE s.id = :student_id AND p.user_id = :user_id
");
$stmt->execute(['student_id' => $student_id, 'user_id' => $parent_user_id]);
$student = $stmt->fetch(PDO::FETCH_OBJ);

if (!$student) {
    redirect('app/views/parent/dashboard.php?error=Access denied or invalid student');
    exit;
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">داشبورد فرزند: <?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></h1>
    <a href="<?php echo URLROOT; ?>/app/views/parent/dashboard.php" class="btn btn-secondary">بازگشت به لیست فرزندان</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-poll me-2"></i>کارنامه و نمرات</h5>
                <p class="card-text">مشاهده نمرات و پیشرفت تحصیلی.</p>
                <a href="<?php echo URLROOT; ?>/app/views/student/view_marks.php?student_id=<?php echo $student->id; ?>" class="btn btn-info">مشاهده نمرات</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-calendar-alt me-2"></i>گزارش حاضری</h5>
                <p class="card-text">مشاهده تاریخچه حاضری و غیابت.</p>
                <a href="<?php echo URLROOT; ?>/app/views/student/view_attendance.php?student_id=<?php echo $student->id; ?>" class="btn btn-info">مشاهده حاضری</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-file-invoice-dollar me-2"></i>وضعیت فیس</h5>
                <p class="card-text">مشاهده وضعیت پرداخت‌های فیس.</p>
                <a href="<?php echo URLROOT; ?>/app/views/student/view_fees.php?student_id=<?php echo $student->id; ?>" class="btn btn-info">مشاهده فیس</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
