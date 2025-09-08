<?php
require_once 'includes/header.php';

// Get teacher ID from session
$teacher_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = :user_id");
$stmt->execute(['user_id' => $teacher_user_id]);
$teacher = $stmt->fetch(PDO::FETCH_OBJ);
$teacher_id = $teacher ? $teacher->id : 0;

// Fetch classes assigned to this teacher
$stmt_classes = $pdo->prepare("
    SELECT DISTINCT c.id, c.name FROM classes c
    JOIN class_subjects cs ON c.id = cs.class_id
    WHERE cs.teacher_id = :teacher_id ORDER BY c.name
");
$stmt_classes->execute(['teacher_id' => $teacher_id]);
$assigned_classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);

// Fetch all exams
$stmt_exams = $pdo->query("SELECT id, name FROM exams ORDER BY name");
$exams = $stmt_exams->fetchAll(PDO::FETCH_OBJ);

// --- Logic to display students and subjects if a class is selected ---
$students = [];
$subjects = [];
$selected_class_id = $_GET['class_id'] ?? null;
$selected_subject_id = $_GET['subject_id'] ?? null;
$selected_exam_id = $_GET['exam_id'] ?? null;

if ($selected_class_id) {
    // Fetch subjects for the selected class taught by this teacher
    $stmt_subjects = $pdo->prepare("
        SELECT s.id, s.name FROM subjects s
        JOIN class_subjects cs ON s.id = cs.subject_id
        WHERE cs.class_id = :class_id AND cs.teacher_id = :teacher_id
        ORDER BY s.name
    ");
    $stmt_subjects->execute(['class_id' => $selected_class_id, 'teacher_id' => $teacher_id]);
    $subjects = $stmt_subjects->fetchAll(PDO::FETCH_OBJ);

    // Fetch students if class, subject, and exam are all selected
    if ($selected_subject_id && $selected_exam_id) {
        $stmt_students = $pdo->prepare("SELECT id, first_name, last_name FROM students WHERE class_id = :class_id ORDER BY first_name, last_name");
        $stmt_students->execute(['class_id' => $selected_class_id]);
        $students = $stmt_students->fetchAll(PDO::FETCH_OBJ);
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ورود نمرات دانش‌آموزان</h1>
</div>

<!-- Selection Form -->
<div class="card mb-4">
    <div class="card-header">انتخاب صنف، مضمون و امتحان</div>
    <div class="card-body">
        <form method="get" action="">
            <div class="row">
                <div class="col-md-4">
                    <label for="class_id" class="form-label">صنف:</label>
                    <select name="class_id" id="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- انتخاب صنف --</option>
                        <?php foreach ($assigned_classes as $class): ?>
                            <option value="<?php echo $class->id; ?>" <?php echo ($selected_class_id == $class->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($selected_class_id): ?>
                <div class="col-md-4">
                    <label for="subject_id" class="form-label">مضمون:</label>
                    <select name="subject_id" id="subject_id" class="form-select">
                        <option value="">-- انتخاب مضمون --</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?php echo $subject->id; ?>" <?php echo ($selected_subject_id == $subject->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($subject->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="exam_id" class="form-label">امتحان:</label>
                    <select name="exam_id" id="exam_id" class="form-select">
                        <option value="">-- انتخاب امتحان --</option>
                        <?php foreach ($exams as $exam): ?>
                            <option value="<?php echo $exam->id; ?>" <?php echo ($selected_exam_id == $exam->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($exam->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary">نمایش لیست</button>
                </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Marks Entry Form -->
<?php if (!empty($students)): ?>
<div class="card">
    <div class="card-header">ورود نمرات</div>
    <div class="card-body">
        <form action="<?php echo URLROOT; ?>/app/controllers/marks_handler.php" method="post">
            <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
            <input type="hidden" name="subject_id" value="<?php echo $selected_subject_id; ?>">
            <input type="hidden" name="exam_id" value="<?php echo $selected_exam_id; ?>">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>نام دانش‌آموز</th>
                        <th>نمره اخذ شده</th>
                        <th>نمره کل</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></td>
                        <td>
                            <input type="number" step="0.01" name="marks[<?php echo $student->id; ?>][obtained]" class="form-control" placeholder="مثلا: 85.5">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="marks[<?php echo $student->id; ?>][total]" class="form-control" value="100">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-success">ذخیره نمرات</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
