<?php
include 'includes/db_connection.php';

// SQL to create students table
$sql_students = "CREATE TABLE IF NOT EXISTS students (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    enrollment_date DATE,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_students) === TRUE) {
    echo "Table 'students' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'students': " . $conn->error . "<br>";
}

// SQL to create teachers table
$sql_teachers = "CREATE TABLE IF NOT EXISTS teachers (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    subject VARCHAR(100),
    hire_date DATE,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_teachers) === TRUE) {
    echo "Table 'teachers' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'teachers': " . $conn->error . "<br>";
}

$conn->close();
?>
