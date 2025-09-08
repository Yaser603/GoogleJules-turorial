<?php
require_once '../app/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize POST data
    $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check for user/email
    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_OBJ);
        // Check password
        if (password_verify($password, $user->password)) {
            // Create session
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->username;
            $_SESSION['user_full_name'] = $user->full_name;
            $_SESSION['user_role'] = $user->role;

            // Redirect based on role
            switch ($user->role) {
                case 'admin':
                    redirect('app/views/admin/dashboard.php');
                    break;
                case 'teacher':
                    redirect('app/views/teacher/dashboard.php');
                    break;
                case 'student':
                    redirect('app/views/student/dashboard.php');
                    break;
                case 'parent':
                    redirect('app/views/parent/dashboard.php');
                    break;
                default:
                    redirect('public/index.php?error=Invalid role');
            }
        } else {
            // Wrong password
            redirect('public/index.php?error=نام کاربری یا رمز عبور اشتباه است');
        }
    } else {
        // No user found
        redirect('public/index.php?error=نام کاربری یا رمز عبور اشتباه است');
    }
} else {
    // Not a POST request
    redirect('public/index.php');
}
?>
