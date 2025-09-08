<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
    $attendance_date = filter_input(INPUT_POST, 'attendance_date', FILTER_SANITIZE_STRING);
    $attendance_data = $_POST['attendance'];

    if (empty($class_id) || empty($attendance_date) || empty($attendance_data)) {
        // Redirect with error if essential data is missing
        redirect('app/views/teacher/manage_attendance.php?error=Invalid data submitted');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // First, delete any existing attendance records for this class on this date
        $sql_delete = "DELETE FROM attendance WHERE class_id = :class_id AND attendance_date = :attendance_date";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([
            'class_id' => $class_id,
            'attendance_date' => $attendance_date
        ]);

        // Now, insert the new attendance records
        $sql_insert = "INSERT INTO attendance (student_id, class_id, attendance_date, status) VALUES (:student_id, :class_id, :attendance_date, :status)";
        $stmt_insert = $pdo->prepare($sql_insert);

        foreach ($attendance_data as $student_id => $status) {
            $stmt_insert->execute([
                'student_id' => $student_id,
                'class_id' => $class_id,
                'attendance_date' => $attendance_date,
                'status' => $status
            ]);
        }

        $pdo->commit();
        redirect('app/views/teacher/manage_attendance.php?class_id=' . $class_id . '&attendance_date=' . $attendance_date . '&success=Attendance saved successfully');

    } catch (PDOException $e) {
        $pdo->rollBack();
        redirect('app/views/teacher/manage_attendance.php?class_id=' . $class_id . '&attendance_date=' . $attendance_date . '&error=Database error: ' . $e->getMessage());
    }
} else {
    redirect('app/views/teacher/dashboard.php');
}
?>
