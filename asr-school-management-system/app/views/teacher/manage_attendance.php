<?php
require_once 'includes/header.php';

// Get teacher ID from session (assuming it's stored after login)
// We need to get the teacher's record ID from the `teachers` table.
$teacher_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = :user_id");
$stmt->execute(['user_id' => $teacher_user_id]);
$teacher = $stmt->fetch(PDO::FETCH_OBJ);
$teacher_id = $teacher ? $teacher->id : 0;

// Fetch classes assigned to this teacher
$stmt = $pdo->prepare("
    SELECT DISTINCT c.id, c.name
    FROM classes c
    JOIN class_subjects cs ON c.id = cs.class_id
    WHERE cs.teacher_id = :teacher_id
    ORDER BY c.name
");
$stmt->execute(['teacher_id' => $teacher_id]);
$assigned_classes = $stmt->fetchAll(PDO::FETCH_OBJ);

// --- Logic to display students if a class is selected ---
$students = [];
$selected_class_id = null;
if (isset($_GET['class_id'])) {
    $selected_class_id = $_GET['class_id'];
    $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM students WHERE class_id = :class_id ORDER BY first_name, last_name");
    $stmt->execute(['class_id' => $selected_class_id]);
    $students = $stmt->fetchAll(PDO::FETCH_OBJ);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت حاضری</h1>
</div>

<!-- Class and Date Selection Form -->
<div class="card mb-4">
    <div class="card-header">انتخاب صنف و تاریخ</div>
    <div class="card-body">
        <form method="get" action="">
            <div class="row">
                <div class="col-md-5">
                    <label for="class_id" class="form-label">صنف:</label>
                    <select name="class_id" id="class_id" class="form-select" required>
                        <option value="">-- انتخاب کنید --</option>
                        <?php foreach ($assigned_classes as $class): ?>
                            <option value="<?php echo $class->id; ?>" <?php echo ($selected_class_id == $class->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="attendance_date" class="form-label">تاریخ:</label>
                    <input type="date" name="attendance_date" id="attendance_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">نمایش دانش‌آموزان</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Student List for Attendance -->
<?php if (!empty($students)): ?>
<div class="card">
    <div class="card-header">لیست دانش‌آموزان</div>
    <div class="card-body">
        <form action="<?php echo URLROOT; ?>/app/controllers/attendance_handler.php" method="post">
            <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
            <input type="hidden" name="attendance_date" value="<?php echo $_GET['attendance_date'] ?? date('Y-m-d'); ?>">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>نام دانش‌آموز</th>
                        <th>وضعیت حاضری</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></td>
                        <td>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="attendance[<?php echo $student->id; ?>]" id="present_<?php echo $student->id; ?>" value="Present" checked>
                                <label class="form-check-label" for="present_<?php echo $student->id; ?>">حاضر</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="attendance[<?php echo $student->id; ?>]" id="absent_<?php echo $student->id; ?>" value="Absent">
                                <label class="form-check-label" for="absent_<?php echo $student->id; ?>">غیرحاضر</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="attendance[<?php echo $student->id; ?>]" id="leave_<?php echo $student->id; ?>" value="Leave">
                                <label class="form-check-label" for="leave_<?php echo $student->id; ?>">موجه (رخصت)</label>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-success">ذخیره حاضری</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
