<?php
include 'includes/db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // sql to delete a record
    $sql = "DELETE FROM teachers WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?message=Teacher+deleted+successfully");
    } else {
        header("Location: index.php?error=Error+deleting+record");
    }
} else {
    header("Location: index.php");
}

$conn->close();
?>
