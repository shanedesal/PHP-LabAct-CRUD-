<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM students WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        // Redirect with success message
        header("Location: select.php?deleted=success");
        exit();
    } else {
        // Redirect with error message
        header("Location: select.php?deleted=error&message=" . urlencode($conn->error));
        exit();
    }
} else {
    // No ID provided, redirect back
    header("Location: select.php");
    exit();
}
?>