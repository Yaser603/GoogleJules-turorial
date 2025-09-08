<?php
require_once 'includes/header.php';

// Fetch all classes and teachers
$stmt_classes = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC");
$classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);

$stmt_teachers = $pdo->query("SELECT id, first_name, last_name FROM teachers ORDER BY first_name ASC");
$teachers = $stmt_teachers->fetchAll(PDO::FETCH_OBJ);

$selected_class_id = $_GET['class_id'] ?? null;
$class_subjects = [];

if ($selected_class_id) {
    // Fetch subjects for the selected class and their currently assigned teacher
    $stmt_class_subjects = $pdo->prepare("
        SELECT s.id as subject_id, s.name as subject_name, cs.teacher_id
        FROM subjects s
        LEFT JOIN class_subjects cs ON s.id = cs.subject_id AND cs.class_id = :class_id
    ");
    // This is a simplified query. A better approach might be a dedicated table for class-subject linkage without the teacher.
    // For now, let's assume all subjects can be taught in all classes.
    $stmt_all_subjects = $pdo->query("SELECT id as subject_id, name as subject_name FROM subjects");
    $all_subjects = $stmt_all_subjects->fetchAll(PDO::FETCH_OBJ);

    $stmt_assignments = $pdo->prepare("SELECT subject_id, teacher_id FROM class_subjects WHERE class_id = :class_id");
    $stmt_assignments->execute(['class_id' => $selected_class_id]);
    $assignments = $stmt_assignments->fetchAll(PDO::FETCH_KEY_PAIR);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">تخصیص معلم به مضمون</h1>
</div>

<!-- Class Selection -->
<div class="card mb-4">
    <div class="card-header">انتخاب صنف</div>
    <div class="card-body">
        <form method="get" action="">
            <div class="row">
                <div class="col-md-6">
                    <label for="class_id" class="form-label">صنف:</label>
                    <select name="class_id" id="class_id" class="form-select" required onchange="this.form.submit()">
                        <option value="">-- انتخاب کنید --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class->id; ?>" <?php echo ($selected_class_id == $class->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Assignments Form -->
<?php if ($selected_class_id): ?>
<div class="card">
    <div class="card-header">تخصیص معلم برای <?php echo htmlspecialchars(array_values(array_filter($classes, fn($c) => $c->id == $selected_class_id))[0]->name ?? ''); ?></div>
    <div class="card-body">
        <form action="<?php echo URLROOT; ?>/app/controllers/academic_handler.php" method="post">
            <input type="hidden" name="action" value="assign_teachers">
            <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>مضمون</th>
                        <th>معلم</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_subjects as $subject): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($subject->subject_name); ?></td>
                        <td>
                            <select name="assignments[<?php echo $subject->subject_id; ?>]" class="form-select">
                                <option value="">-- انتخاب معلم --</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher->id; ?>" <?php echo (isset($assignments[$subject->subject_id]) && $assignments[$subject->subject_id] == $teacher->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($teacher->first_name . ' ' . $teacher->last_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-success">ذخیره تخصیص‌ها</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
