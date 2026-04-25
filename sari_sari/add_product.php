<?php
include 'db_connect.php';

if (isset($_POST['submit'])) {
    // 1. Grab the data from the form
    $name = $_POST['item_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // 2. The "Magic Sentence" (SQL) to insert data
    $sql = "INSERT INTO products (item_name, price, stock) VALUES ('$name', '$price', '$stock')";

    // 3. Execute the command
    if (mysqli_query($conn, $sql)) {
        // If successful, go back to the main page
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>