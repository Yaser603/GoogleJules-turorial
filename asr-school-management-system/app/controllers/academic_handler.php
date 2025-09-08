<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

// --- HANDLE POST REQUESTS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        // --- CLASS MANAGEMENT ---
        case 'add_class':
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $numeric_name = filter_input(INPUT_POST, 'numeric_name', FILTER_SANITIZE_NUMBER_INT);
            if (empty($name) || empty($numeric_name)) {
                redirect('app/views/admin/manage_classes.php?error=All fields are required');
            }
            try {
                $sql = "INSERT INTO classes (name, numeric_name) VALUES (:name, :numeric_name)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['name' => $name, 'numeric_name' => $numeric_name]);
                redirect('app/views/admin/manage_classes.php?success=Class added successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_classes.php?error=Database error: ' . $e->getMessage());
            }
            break;

        case 'edit_class':
            $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $numeric_name = filter_input(INPUT_POST, 'numeric_name', FILTER_SANITIZE_NUMBER_INT);
            if (empty($class_id) || empty($name) || empty($numeric_name)) {
                redirect('app/views/admin/manage_classes.php?error=All fields are required');
            }
            try {
                $sql = "UPDATE classes SET name = :name, numeric_name = :numeric_name WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $class_id, 'name' => $name, 'numeric_name' => $numeric_name]);
                redirect('app/views/admin/manage_classes.php?success=Class updated successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_classes.php?error=Database error: ' . $e->getMessage());
            }
            break;

        // --- SUBJECT MANAGEMENT ---
        case 'add_subject':
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $code = filter_input(INPUT_POST, 'code', FILTER_SANITIZE_STRING);
            if (empty($name) || empty($code)) {
                redirect('app/views/admin/manage_subjects.php?error=All fields are required');
            }
            try {
                $sql = "INSERT INTO subjects (name, code) VALUES (:name, :code)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['name' => $name, 'code' => $code]);
                redirect('app/views/admin/manage_subjects.php?success=Subject added successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_subjects.php?error=Database error: ' . $e->getMessage());
            }
            break;

        case 'edit_subject':
            $subject_id = filter_input(INPUT_POST, 'subject_id', FILTER_SANITIZE_NUMBER_INT);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $code = filter_input(INPUT_POST, 'code', FILTER_SANITIZE_STRING);
            if (empty($subject_id) || empty($name) || empty($code)) {
                redirect('app/views/admin/manage_subjects.php?error=All fields are required');
            }
            try {
                $sql = "UPDATE subjects SET name = :name, code = :code WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $subject_id, 'name' => $name, 'code' => $code]);
                redirect('app/views/admin/manage_subjects.php?success=Subject updated successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_subjects.php?error=Database error: ' . $e->getMessage());
            }
            break;

        // --- EXAM MANAGEMENT ---
        case 'add_exam':
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $academic_year = filter_input(INPUT_POST, 'academic_year', FILTER_SANITIZE_STRING);
            if (empty($name) || empty($academic_year)) {
                redirect('app/views/admin/manage_exams.php?error=All fields are required');
            }
            try {
                $sql = "INSERT INTO exams (name, academic_year) VALUES (:name, :academic_year)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['name' => $name, 'academic_year' => $academic_year]);
                redirect('app/views/admin/manage_exams.php?success=Exam added successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_exams.php?error=Database error: ' . $e->getMessage());
            }
            break;

        case 'edit_exam':
            $exam_id = filter_input(INPUT_POST, 'exam_id', FILTER_SANITIZE_NUMBER_INT);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $academic_year = filter_input(INPUT_POST, 'academic_year', FILTER_SANITIZE_STRING);
            if (empty($exam_id) || empty($name) || empty($academic_year)) {
                redirect('app/views/admin/manage_exams.php?error=All fields are required');
            }
            try {
                $sql = "UPDATE exams SET name = :name, academic_year = :academic_year WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $exam_id, 'name' => $name, 'academic_year' => $academic_year]);
                redirect('app/views/admin/manage_exams.php?success=Exam updated successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_exams.php?error=Database error: ' . $e->getMessage());
            }
            break;

        // --- TEACHER ASSIGNMENT ---
        case 'assign_teachers':
            $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
            $assignments = $_POST['assignments'] ?? [];
            if (empty($class_id)) {
                redirect('app/views/admin/assign_subject.php?error=Invalid class');
            }
            try {
                $pdo->beginTransaction();
                $sql_delete = "DELETE FROM class_subjects WHERE class_id = :class_id";
                $stmt_delete = $pdo->prepare($sql_delete);
                $stmt_delete->execute(['class_id' => $class_id]);

                $sql_insert = "INSERT INTO class_subjects (class_id, subject_id, teacher_id) VALUES (:class_id, :subject_id, :teacher_id)";
                $stmt_insert = $pdo->prepare($sql_insert);
                foreach ($assignments as $subject_id => $teacher_id) {
                    if (!empty($teacher_id)) {
                        $stmt_insert->execute(['class_id' => $class_id, 'subject_id' => $subject_id, 'teacher_id' => $teacher_id]);
                    }
                }
                $pdo->commit();
                redirect('app/views/admin/assign_subject.php?class_id=' . $class_id . '&success=Assignments saved successfully');
            } catch (PDOException $e) {
                $pdo->rollBack();
                redirect('app/views/admin/assign_subject.php?class_id=' . $class_id . '&error=Database error: ' . $e->getMessage());
            }
            break;

        default:
            redirect('app/views/admin/dashboard.php');
            break;
    }
}
// --- HANDLE GET REQUESTS ---
elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'delete_class':
            $class_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (empty($class_id)) redirect('app/views/admin/manage_classes.php?error=Invalid ID');
            try {
                $sql = "DELETE FROM classes WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $class_id]);
                redirect('app/views/admin/manage_classes.php?success=Class deleted successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_classes.php?error=Database error: ' . $e->getMessage());
            }
            break;

        case 'delete_subject':
            $subject_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (empty($subject_id)) redirect('app/views/admin/manage_subjects.php?error=Invalid ID');
            try {
                $sql = "DELETE FROM subjects WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $subject_id]);
                redirect('app/views/admin/manage_subjects.php?success=Subject deleted successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_subjects.php?error=Database error: ' . $e->getMessage());
            }
            break;

        case 'delete_exam':
            $exam_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (empty($exam_id)) redirect('app/views/admin/manage_exams.php?error=Invalid ID');
            try {
                $sql = "DELETE FROM exams WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $exam_id]);
                redirect('app/views/admin/manage_exams.php?success=Exam deleted successfully');
            } catch (PDOException $e) {
                redirect('app/views/admin/manage_exams.php?error=Database error: ' . $e->getMessage());
            }
            break;

        default:
            // Do nothing or redirect to dashboard if GET action is unknown
            break;
    }
}
// --- REDIRECT IF NOT POST OR GET ---
else {
    redirect('app/views/admin/dashboard.php');
}
?>
