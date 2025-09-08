<?php
require_once 'includes/header.php';

// Get student's class ID
$student_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT class_id FROM students WHERE user_id = :user_id");
$stmt->execute(['user_id' => $student_user_id]);
$student = $stmt->fetch(PDO::FETCH_OBJ);
$class_id = $student ? $student->class_id : 0;

$timetable = [];
if ($class_id) {
    // Fetch timetable for this class
    $stmt_timetable = $pdo->prepare("
        SELECT t.day_of_week, t.start_time, s.name as subject_name, th.first_name, th.last_name
        FROM timetables t
        JOIN subjects s ON t.subject_id = s.id
        JOIN teachers th ON t.teacher_id = th.id
        WHERE t.class_id = :class_id
    ");
    $stmt_timetable->execute(['class_id' => $class_id]);
    $timetable_data = $stmt_timetable->fetchAll(PDO::FETCH_OBJ);
    foreach($timetable_data as $entry) {
        $timetable[$entry->day_of_week][$entry->start_time] = $entry;
    }
}

$days_of_week = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];
$time_slots = ['08:00:00' => '08:00 - 09:00', '09:00:00' => '09:00 - 10:00', '10:00:00' => '10:00 - 11:00', '11:00:00' => '11:00 - 12:00'];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">تقسیم اوقات درسی</h1>
</div>

<?php if (empty($timetable)): ?>
    <div class="alert alert-info">تقسیم اوقات درسی برای صنف شما هنوز تنظیم نشده است.</div>
<?php else: ?>
<div class="card">
    <div class="card-body">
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
                            <?php if (isset($timetable[$day][$time_key])):
                                $entry = $timetable[$day][$time_key];
                            ?>
                                <strong><?php echo htmlspecialchars($entry->subject_name); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($entry->first_name . ' ' . $entry->last_name); ?></small>
                            <?php else: ?>
                                --
                            <?php endif; ?>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
