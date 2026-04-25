<?php
include 'db_connect.php';

$id = $_GET['id'];

// SQL: Set stock to current stock MINUS 1
$sql = "UPDATE products SET stock = stock - 1 WHERE id = $id AND stock > 0";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error updating stock: " . mysqli_error($conn);
}
?>