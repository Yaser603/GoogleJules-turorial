<?php
// This view can be accessed by both students and parents.
// We need to determine who is viewing the page.
$is_parent_view = isset($_GET['student_id']);

if ($is_parent_view) {
    // If a parent is viewing, use the parent's header
    require_once dirname(__FILE__) . '/../parent/includes/header.php';
} else {
    // Otherwise, use the student's own header
    require_once 'includes/header.php';
}


// Determine the student ID
$student_id = 0;
if ($is_parent_view) {
    $student_id = $_GET['student_id'];
    // Optional: Add a security check to ensure the logged-in parent can view this student
} else {
    // If student is viewing their own page
    $student_user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $student_user_id]);
    $student = $stmt->fetch(PDO::FETCH_OBJ);
    $student_id = $student ? $student->id : 0;
}


// Fetch marks for this student, grouped by exam
$stmt_marks = $pdo->prepare("
    SELECT
        e.name as exam_name,
        s.name as subject_name,
        m.marks_obtained,
        m.total_marks
    FROM marks m
    JOIN subjects s ON m.subject_id = s.id
    JOIN exams e ON m.exam_id = e.id
    WHERE m.student_id = :student_id
    ORDER BY e.name, s.name
");
$stmt_marks->execute(['student_id' => $student_id]);
$marks_results = $stmt_marks->fetchAll(PDO::FETCH_OBJ);

// Group results by exam name for display
$grouped_marks = [];
foreach ($marks_results as $mark) {
    $grouped_marks[$mark->exam_name][] = $mark;
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">کارنامه و نمرات</h1>
</div>

<?php if (empty($grouped_marks)): ?>
    <div class="alert alert-info">هنوز هیچ نمره‌ای برای شما ثبت نشده است.</div>
<?php else: ?>
    <?php foreach ($grouped_marks as $exam_name => $marks): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5><?php echo htmlspecialchars($exam_name); ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>مضمون</th>
                                <th>نمره اخذ شده</th>
                                <th>نمره کل</th>
                                <th>فیصدی</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_obtained = 0;
                            $total_possible = 0;
                            foreach ($marks as $mark):
                                $total_obtained += $mark->marks_obtained;
                                $total_possible += $mark->total_marks;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mark->subject_name); ?></td>
                                <td><?php echo htmlspecialchars($mark->marks_obtained); ?></td>
                                <td><?php echo htmlspecialchars($mark->total_marks); ?></td>
                                <td><?php echo ($mark->total_marks > 0) ? round(($mark->marks_obtained / $mark->total_marks) * 100, 2) . '%' : 'N/A'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th>مجموع</th>
                                <th><?php echo $total_obtained; ?></th>
                                <th><?php echo $total_possible; ?></th>
                                <th><?php echo ($total_possible > 0) ? round(($total_obtained / $total_possible) * 100, 2) . '%' : 'N/A'; ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
