<?php
include 'includes/db_connection.php';

$message = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $enrollment_date = $_POST['enrollment_date'];

        $sql = "UPDATE students SET first_name='$first_name', last_name='$last_name', email='$email', phone='$phone', address='$address', enrollment_date='$enrollment_date' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            $message = "Record updated successfully";
        } else {
            $message = "Error updating record: " . $conn->error;
        }
    }

    $sql = "SELECT * FROM students WHERE id=$id";
    $result = $conn->query($sql);
    $student = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo (strpos($message, 'Error') === false) ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($student): ?>
    <form method="post" action="edit_student.php?id=<?php echo $id; ?>">
      First Name: <input type="text" name="first_name" value="<?php echo $student['first_name']; ?>" required><br><br>
      Last Name: <input type="text" name="last_name" value="<?php echo $student['last_name']; ?>" required><br><br>
      Email: <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>
      Phone: <input type="text" name="phone" value="<?php echo $student['phone']; ?>"><br><br>
      Address: <textarea name="address"><?php echo $student['address']; ?></textarea><br><br>
      Enrollment Date: <input type="date" name="enrollment_date" value="<?php echo $student['enrollment_date']; ?>" required><br><br>
      <input type="submit" value="Update Student">
    </form>
    <?php else: ?>
        <p>Student not found.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
