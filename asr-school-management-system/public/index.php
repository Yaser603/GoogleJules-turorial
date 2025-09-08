<?php
require_once '../app/core/config.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Redirect based on role
    switch ($_SESSION['user_role']) {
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
            // If role is not set or invalid, logout
            redirect('public/logout.php');
            break;
    }
} else {
    // If not logged in, show login page
    require_once '../app/views/login_view.php';
}
?>
