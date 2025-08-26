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
        $subject = $_POST['subject'];
        $hire_date = $_POST['hire_date'];

        $sql = "UPDATE teachers SET first_name='$first_name', last_name='$last_name', email='$email', phone='$phone', subject='$subject', hire_date='$hire_date' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            $message = "Record updated successfully";
        } else {
            $message = "Error updating record: " . $conn->error;
        }
    }

    $sql = "SELECT * FROM teachers WHERE id=$id";
    $result = $conn->query($sql);
    $teacher = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Teacher</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo (strpos($message, 'Error') === false) ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($teacher): ?>
    <form method="post" action="edit_teacher.php?id=<?php echo $id; ?>">
      First Name: <input type="text" name="first_name" value="<?php echo $teacher['first_name']; ?>" required><br><br>
      Last Name: <input type="text" name="last_name" value="<?php echo $teacher['last_name']; ?>" required><br><br>
      Email: <input type="email" name="email" value="<?php echo $teacher['email']; ?>" required><br><br>
      Phone: <input type="text" name="phone" value="<?php echo $teacher['phone']; ?>"><br><br>
      Subject: <input type="text" name="subject" value="<?php echo $teacher['subject']; ?>"><br><br>
      Hire Date: <input type="date" name="hire_date" value="<?php echo $teacher['hire_date']; ?>" required><br><br>
      <input type="submit" value="Update Teacher">
    </form>
    <?php else: ?>
        <p>Teacher not found.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
