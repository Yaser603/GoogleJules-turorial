<?php
require_once dirname(dirname(__FILE__)) . '/core/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_user') {
    // Sanitize POST data
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);

    // Validate input
    if (empty($full_name) || empty($username) || empty($password) || empty($role)) {
        // Handle error - for simplicity, redirecting with an error message
        // In a real app, you'd show errors on the form itself.
        redirect('app/views/admin/add_user.php?error=All fields are required');
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare SQL statement
        $sql = "INSERT INTO users (full_name, username, password, role) VALUES (:full_name, :username, :password, :role)";
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $role);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to the user list with a success message
            redirect('app/views/admin/manage_users.php?success=User added successfully');
        } else {
            redirect('app/views/admin/add_user.php?error=Failed to add user');
        }
    } catch (PDOException $e) {
        // Check for duplicate username
        if ($e->getCode() == 23000) { // Integrity constraint violation
            redirect('app/views/admin/add_user.php?error=Username already exists');
        } else {
            // Other database error
            redirect('app/views/admin/add_user.php?error=Database error: ' . $e->getMessage());
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_user') {
    // Sanitize POST data
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_SANITIZE_NUMBER_INT);
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);

    // Validate input
    if (empty($user_id) || empty($full_name) || empty($username) || empty($role)) {
        redirect('app/views/admin/edit_user.php?id=' . $user_id . '&error=All fields except password are required');
        exit;
    }

    try {
        // Check if password needs to be updated
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET full_name = :full_name, username = :username, password = :password, role = :role WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':password', $hashed_password);
        } else {
            $sql = "UPDATE users SET full_name = :full_name, username = :username, role = :role WHERE id = :id";
            $stmt = $pdo->prepare($sql);
        }

        // Bind common parameters
        $stmt->bindParam(':id', $user_id);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':role', $role);

        // Execute the statement
        if ($stmt->execute()) {
            redirect('app/views/admin/manage_users.php?success=User updated successfully');
        } else {
            redirect('app/views/admin/edit_user.php?id=' . $user_id . '&error=Failed to update user');
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            redirect('app/views/admin/edit_user.php?id=' . $user_id . '&error=Username already exists');
        } else {
            redirect('app/views/admin/edit_user.php?id=' . $user_id . '&error=Database error: ' . $e->getMessage());
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete_user' && isset($_GET['id'])) {
    // Sanitize GET data
    $user_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

    // Prevent admin from deleting themselves
    if ($user_id == $_SESSION['user_id']) {
        redirect('app/views/admin/manage_users.php?error=You cannot delete your own account.');
        exit;
    }

    try {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $user_id);

        if ($stmt->execute()) {
            redirect('app/views/admin/manage_users.php?success=User deleted successfully');
        } else {
            redirect('app/views/admin/manage_users.php?error=Failed to delete user');
        }
    } catch (PDOException $e) {
        redirect('app/views/admin/manage_users.php?error=Database error: ' . $e->getMessage());
    }
} else {
    // If not a valid request, redirect to dashboard
    redirect('app/views/admin/dashboard.php');
}
?>
