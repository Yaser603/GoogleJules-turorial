<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_student') {
    // --- Sanitize Student Data ---
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $admission_no = filter_input(INPUT_POST, 'admission_no', FILTER_SANITIZE_STRING);
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_SANITIZE_NUMBER_INT);
    $dob = filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $student_username = filter_input(INPUT_POST, 'student_username', FILTER_SANITIZE_STRING);
    $student_password = $_POST['student_password'];

    // --- Sanitize Parent Data ---
    $father_name = filter_input(INPUT_POST, 'father_name', FILTER_SANITIZE_STRING);
    $father_phone = filter_input(INPUT_POST, 'father_phone', FILTER_SANITIZE_STRING);
    $mother_name = filter_input(INPUT_POST, 'mother_name', FILTER_SANITIZE_STRING);
    $mother_phone = filter_input(INPUT_POST, 'mother_phone', FILTER_SANITIZE_STRING);
    $parent_username = filter_input(INPUT_POST, 'parent_username', FILTER_SANITIZE_STRING);
    $parent_password = $_POST['parent_password'];

    // --- Start Transaction ---
    try {
        $pdo->beginTransaction();

        $parent_id = null;
        // --- Create or Find Parent Account ---
        if (!empty($father_name) || !empty($parent_username)) {
            $parent_user_id = null;

            // If a new parent username is provided, create a new user account for them
            if (!empty($parent_username) && !empty($parent_password)) {
                $hashed_parent_password = password_hash($parent_password, PASSWORD_DEFAULT);
                $sql_parent_user = "INSERT INTO users (username, password, role, full_name) VALUES (:username, :password, 'parent', :full_name)";
                $stmt_parent_user = $pdo->prepare($sql_parent_user);
                $stmt_parent_user->execute([
                    'username' => $parent_username,
                    'password' => $hashed_parent_password,
                    'full_name' => $father_name ?? 'Parent'
                ]);
                $parent_user_id = $pdo->lastInsertId();
            }

            // Create the parent details record
            $sql_parent = "INSERT INTO parents (user_id, father_name, father_phone, mother_name, mother_phone) VALUES (:user_id, :fname, :fphone, :mname, :mphone)";
            $stmt_parent = $pdo->prepare($sql_parent);
            $stmt_parent->execute([
                'user_id' => $parent_user_id,
                'fname' => $father_name,
                'fphone' => $father_phone,
                'mname' => $mother_name,
                'mphone' => $mother_phone
            ]);
            $parent_id = $pdo->lastInsertId();
        }

        // --- Create Student User Account ---
        $hashed_student_password = password_hash($student_password, PASSWORD_DEFAULT);
        $sql_student_user = "INSERT INTO users (username, password, role, full_name) VALUES (:username, :password, 'student', :full_name)";
        $stmt_student_user = $pdo->prepare($sql_student_user);
        $stmt_student_user->execute([
            'username' => $student_username,
            'password' => $hashed_student_password,
            'full_name' => $first_name . ' ' . $last_name
        ]);
        $student_user_id = $pdo->lastInsertId();

        // --- Handle Photo Upload ---
        $photo_path = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $target_dir = dirname(dirname(dirname(__FILE__))) . "/public/uploads/images/";
            $file_name = "student_" . time() . "_" . basename($_FILES["photo"]["name"]);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = "public/uploads/images/" . $file_name;
            }
        }

        // --- Create Student Record ---
        $sql_student = "INSERT INTO students (user_id, admission_no, first_name, last_name, dob, gender, address, photo, class_id, parent_id)
                        VALUES (:user_id, :admission, :fname, :lname, :dob, :gender, :address, :photo, :class_id, :parent_id)";
        $stmt_student = $pdo->prepare($sql_student);
        $stmt_student->execute([
            'user_id' => $student_user_id,
            'admission' => $admission_no,
            'fname' => $first_name,
            'lname' => $last_name,
            'dob' => $dob,
            'gender' => $gender,
            'address' => $address,
            'photo' => $photo_path,
            'class_id' => $class_id,
            'parent_id' => $parent_id
        ]);

        $pdo->commit();
        redirect('app/views/admin/manage_students.php?success=Student registered successfully');

    } catch (PDOException $e) {
        $pdo->rollBack();
        redirect('app/views/admin/add_student.php?error=' . urlencode($e->getMessage()));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'promote_students') {
    $from_class_id = filter_input(INPUT_POST, 'from_class_id', FILTER_SANITIZE_NUMBER_INT);
    $to_class_id = filter_input(INPUT_POST, 'to_class_id', FILTER_SANITIZE_NUMBER_INT);

    if (empty($from_class_id) || empty($to_class_id)) {
        redirect('app/views/admin/promote_students.php?error=Both classes must be selected');
        exit;
    }

    if ($from_class_id == $to_class_id) {
        redirect('app/views/admin/promote_students.php?error=From and To classes cannot be the same');
        exit;
    }

    try {
        $sql = "UPDATE students SET class_id = :to_class_id WHERE class_id = :from_class_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'to_class_id' => $to_class_id,
            'from_class_id' => $from_class_id
        ]);

        redirect('app/views/admin/promote_students.php?success=Students promoted successfully. Affected rows: ' . $stmt->rowCount());

    } catch (PDOException $e) {
        redirect('app/views/admin/promote_students.php?error=Database error: ' . $e->getMessage());
    }
} else {
    redirect('app/views/admin/dashboard.php');
}
?>
