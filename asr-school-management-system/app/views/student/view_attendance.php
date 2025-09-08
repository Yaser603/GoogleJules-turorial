<?php
// This view can be accessed by both students and parents.
$is_parent_view = isset($_GET['student_id']);

if ($is_parent_view) {
    require_once dirname(__FILE__) . '/../parent/includes/header.php';
} else {
    require_once 'includes/header.php';
}

// Determine the student ID
$student_id = 0;
if ($is_parent_view) {
    $student_id = $_GET['student_id'];
} else {
    $student_user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $student_user_id]);
    $student = $stmt->fetch(PDO::FETCH_OBJ);
    $student_id = $student ? $student->id : 0;
}

// Fetch attendance records for this student
$stmt_attendance = $pdo->prepare("
    SELECT attendance_date, status
    FROM attendance
    WHERE student_id = :student_id
    ORDER BY attendance_date DESC
");
$stmt_attendance->execute(['student_id' => $student_id]);
$attendance_log = $stmt_attendance->fetchAll(PDO::FETCH_OBJ);

// Calculate stats
$stats = [
    'Present' => 0,
    'Absent' => 0,
    'Leave' => 0,
    'Total' => count($attendance_log)
];
foreach ($attendance_log as $record) {
    if (isset($stats[$record->status])) {
        $stats[$record->status]++;
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">گزارش حاضری</h1>
</div>

<!-- Attendance Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">حاضر</h5>
                <p class="card-text fs-4"><?php echo $stats['Present']; ?> روز</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">غیرحاضر</h5>
                <p class="card-text fs-4"><?php echo $stats['Absent']; ?> روز</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">موجه (رخصت)</h5>
                <p class="card-text fs-4"><?php echo $stats['Leave']; ?> روز</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">مجموع روزها</h5>
                <p class="card-text fs-4"><?php echo $stats['Total']; ?> روز</p>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Log -->
<div class="card">
    <div class="card-header">تاریخچه حاضری</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($attendance_log)): ?>
                        <tr>
                            <td colspan="2" class="text-center">هیچ رکوردی یافت نشد.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($attendance_log as $record): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record->attendance_date); ?></td>
                                <td>
                                    <?php
                                    $status_map = [
                                        'Present' => ['text' => 'حاضر', 'class' => 'success'],
                                        'Absent' => ['text' => 'غیرحاضر', 'class' => 'danger'],
                                        'Leave' => ['text' => 'موجه', 'class' => 'warning'],
                                    ];
                                    $status_info = $status_map[$record->status] ?? ['text' => 'نامشخص', 'class' => 'secondary'];
                                    echo '<span class="badge bg-' . $status_info['class'] . '">' . $status_info['text'] . '</span>';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
