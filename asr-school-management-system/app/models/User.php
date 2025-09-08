<?php
class User {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Get all users from the database
    public function getAllUsers() {
        $this->db->query("SELECT id, username, full_name, role, created_at, is_active FROM users ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // A placeholder for the database handler class
    // In a real MVC framework, this would be more robust.
    // For this project, we can adapt the PDO object directly.
    // This is a simplified representation.
}

// Note: For this project, I will not build a full custom MVC framework.
// I will instantiate this class and pass the PDO object from config.php where needed.
// For example:
// require_once 'User.php';
// $userModel = new User($pdo);
// $users = $userModel->getAllUsers();
// However, to make it work with the current structure, I'll adjust the logic in the view file itself.
// A better approach would be a controller that fetches data and passes it to the view.
// Let's create a simplified controller-like logic at the top of the view page for now.
?>
