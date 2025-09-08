<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
    $subject_id = filter_input(INPUT_POST, 'subject_id', FILTER_SANITIZE_NUMBER_INT);
    $exam_id = filter_input(INPUT_POST, 'exam_id', FILTER_SANITIZE_NUMBER_INT);
    $marks_data = $_POST['marks'];

    if (empty($class_id) || empty($subject_id) || empty($exam_id) || empty($marks_data)) {
        redirect('app/views/teacher/manage_marks.php?error=Invalid data submitted');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // First, delete existing marks to avoid duplicates
        $sql_delete = "DELETE FROM marks WHERE subject_id = :subject_id AND exam_id = :exam_id AND student_id IN (SELECT id FROM students WHERE class_id = :class_id)";
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([
            'subject_id' => $subject_id,
            'exam_id' => $exam_id,
            'class_id' => $class_id
        ]);

        // Now, insert the new marks
        $sql_insert = "INSERT INTO marks (student_id, subject_id, exam_id, marks_obtained, total_marks) VALUES (:student_id, :subject_id, :exam_id, :marks_obtained, :total_marks)";
        $stmt_insert = $pdo->prepare($sql_insert);

        foreach ($marks_data as $student_id => $marks) {
            // Only insert if marks are actually entered
            if (!empty($marks['obtained'])) {
                $stmt_insert->execute([
                    'student_id' => $student_id,
                    'subject_id' => $subject_id,
                    'exam_id' => $exam_id,
                    'marks_obtained' => $marks['obtained'],
                    'total_marks' => $marks['total']
                ]);
            }
        }

        $pdo->commit();
        redirect('app/views/teacher/manage_marks.php?class_id=' . $class_id . '&subject_id=' . $subject_id . '&exam_id=' . $exam_id . '&success=Marks saved successfully');

    } catch (PDOException $e) {
        $pdo->rollBack();
        redirect('app/views/teacher/manage_marks.php?class_id=' . $class_id . '&subject_id=' . $subject_id . '&exam_id=' . $exam_id . '&error=Database error: ' . $e->getMessage());
    }
} else {
    redirect('app/views/teacher/dashboard.php');
}
?>
