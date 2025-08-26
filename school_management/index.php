<?php
include 'includes/db_connection.php';

// Fetch all students
$sql_students = "SELECT id, first_name, last_name, email, enrollment_date FROM students";
$result_students = $conn->query($sql_students);

// Fetch all teachers
$sql_teachers = "SELECT id, first_name, last_name, email, subject FROM teachers";
$result_teachers = $conn->query($sql_teachers);
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Management System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>School Management System</h1>

    <div class="menu">
        <a href="add_student.php">Add Student</a>
        <a href="add_teacher.php">Add Teacher</a>
    </div>

    <h2>Students List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Enrollment Date</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result_students->num_rows > 0) {
            while($row = $result_students->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["first_name"] . "</td>";
                echo "<td>" . $row["last_name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["enrollment_date"] . "</td>";
                echo "<td><a href='edit_student.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_student.php?id=" . $row["id"] . "'>Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No students found</td></tr>";
        }
        ?>
    </table>

    <h2>Teachers List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result_teachers->num_rows > 0) {
            while($row = $result_teachers->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["first_name"] . "</td>";
                echo "<td>" . $row["last_name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["subject"] . "</td>";
                echo "<td><a href='edit_teacher.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_teacher.php?id=" . $row["id"] . "'>Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No teachers found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
