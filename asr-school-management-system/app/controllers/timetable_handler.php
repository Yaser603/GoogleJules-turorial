<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['class_id'])) {
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
    $timetable_data = $_POST['timetable'];

    if (empty($class_id)) {
        redirect('app/views/admin/manage_timetable.php?error=Invalid class');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Delete old timetable for this class
        $sql_delete = "DELETE FROM timetables WHERE class_id = :class_id";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute(['class_id' => $class_id]);

        // Insert new timetable entries
        $sql_insert = "INSERT INTO timetables (class_id, subject_id, teacher_id, day_of_week, start_time, end_time) VALUES (:class_id, :subject_id, :teacher_id, :day_of_week, :start_time, :end_time)";
        $stmt_insert = $pdo->prepare($sql_insert);

        // We need to fetch the teacher_id for each subject_id in this class
        $stmt_teacher_map = $pdo->prepare("SELECT subject_id, teacher_id FROM class_subjects WHERE class_id = :class_id");
        $stmt_teacher_map->execute(['class_id' => $class_id]);
        $teacher_map = $stmt_teacher_map->fetchAll(PDO::FETCH_KEY_PAIR);

        foreach ($timetable_data as $day => $slots) {
            foreach ($slots as $start_time => $subject_id) {
                if (!empty($subject_id)) {
                    // Calculate end_time (assuming 1-hour slots for now)
                    $end_time = date('H:i:s', strtotime($start_time . ' +1 hour'));
                    $teacher_id = $teacher_map[$subject_id] ?? null;

                    if ($teacher_id) {
                        $stmt_insert->execute([
                            'class_id' => $class_id,
                            'subject_id' => $subject_id,
                            'teacher_id' => $teacher_id,
                            'day_of_week' => $day,
                            'start_time' => $start_time,
                            'end_time' => $end_time
                        ]);
                    }
                }
            }
        }

        $pdo->commit();
        redirect('app/views/admin/manage_timetable.php?class_id=' . $class_id . '&success=Timetable saved successfully');

    } catch (PDOException $e) {
        $pdo->rollBack();
        redirect('app/views/admin/manage_timetable.php?class_id=' . $class_id . '&error=Database error: ' . $e->getMessage());
    }
} else {
    redirect('app/views/admin/dashboard.php');
}
?>
