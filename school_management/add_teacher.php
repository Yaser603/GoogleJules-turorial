<?php
include 'includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $hire_date = $_POST['hire_date'];

    $sql = "INSERT INTO teachers (first_name, last_name, email, phone, subject, hire_date)
    VALUES ('$first_name', '$last_name', '$email', '$phone', '$subject', '$hire_date')";

    if ($conn->query($sql) === TRUE) {
        $message = "New teacher added successfully";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Add New Teacher</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo ($conn->query($sql) === TRUE) ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
      First Name: <input type="text" name="first_name" required><br><br>
      Last Name: <input type="text" name="last_name" required><br><br>
      Email: <input type="email" name="email" required><br><br>
      Phone: <input type="text" name="phone"><br><br>
      Subject: <input type="text" name="subject"><br><br>
      Hire Date: <input type="date" name="hire_date" required><br><br>
      <input type="submit" value="Add Teacher">
    </form>

    <br>
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
