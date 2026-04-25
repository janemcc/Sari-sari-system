<?php
include 'db_connect.php';

$id = $_GET['id']; // Get the ID from the URL

$sql = "DELETE FROM products WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>