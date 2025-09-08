<?php
require_once 'includes/header.php';

// Fetch all classes
$stmt_classes = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC");
$classes = $stmt_classes->fetchAll(PDO::FETCH_OBJ);

$selected_class_id = $_GET['class_id'] ?? null;
$subjects_and_teachers = [];
$timetable = [];

if ($selected_class_id) {
    // Fetch subjects and their assigned teachers for the selected class
    $stmt_subjects = $pdo->prepare("
        SELECT cs.subject_id, s.name as subject_name, t.first_name, t.last_name
        FROM class_subjects cs
        JOIN subjects s ON cs.subject_id = s.id
        JOIN teachers t ON cs.teacher_id = t.id
        WHERE cs.class_id = :class_id
    ");
    $stmt_subjects->execute(['class_id' => $selected_class_id]);
    $subjects_and_teachers = $stmt_subjects->fetchAll(PDO::FETCH_OBJ);

    // Fetch existing timetable for this class
    $stmt_timetable = $pdo->prepare("SELECT day_of_week, start_time, subject_id FROM timetables WHERE class_id = :class_id");
    $stmt_timetable->execute(['class_id' => $selected_class_id]);
    $timetable_data = $stmt_timetable->fetchAll(PDO::FETCH_OBJ);
    foreach($timetable_data as $entry) {
        $timetable[$entry->day_of_week][$entry->start_time] = $entry->subject_id;
    }
}

$days_of_week = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];
$time_slots = ['08:00:00' => '08:00 - 09:00', '09:00:00' => '09:00 - 10:00', '10:00:00' => '10:00 - 11:00', '11:00:00' => '11:00 - 12:00'];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مدیریت تقسیم اوقات</h1>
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

<!-- Timetable Grid -->
<?php if ($selected_class_id): ?>
<div class="card">
    <div class="card-header">جدول تقسیم اوقات برای <?php echo htmlspecialchars(array_values(array_filter($classes, fn($c) => $c->id == $selected_class_id))[0]->name ?? ''); ?></div>
    <div class="card-body">
        <form action="<?php echo URLROOT; ?>/app/controllers/timetable_handler.php" method="post">
            <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>زمان / روز</th>
                            <?php foreach ($days_of_week as $day): ?>
                                <th><?php echo $day; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($time_slots as $time_key => $time_label): ?>
                        <tr>
                            <td><?php echo $time_label; ?></td>
                            <?php foreach ($days_of_week as $day): ?>
                            <td>
                                <select name="timetable[<?php echo $day; ?>][<?php echo $time_key; ?>]" class="form-select">
                                    <option value="">-- خالی --</option>
                                    <?php foreach ($subjects_and_teachers as $subject): ?>
                                        <option value="<?php echo $subject->subject_id; ?>" <?php echo (isset($timetable[$day][$time_key]) && $timetable[$day][$time_key] == $subject->subject_id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject->subject_name . ' (' . $subject->first_name . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-success">ذخیره تقسیم اوقات</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
