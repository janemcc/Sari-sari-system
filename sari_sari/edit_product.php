<?php 
include 'db_connect.php'; 

// 1. Get the ID of the item we want to edit
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
}

// 2. Handle the Save/Update button click
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE products SET item_name='$name', price='$price', stock='$stock' WHERE id=$id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Go back home after saving
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item | Sari-Sari Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow p-4">
        <h3 class="text-success mb-4">Edit Product</h3>
        <form action="edit_product.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Item Name</label>
                <input type="text" name="item_name" class="form-control" value="<?php echo $row['item_name']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Price (₱)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?php echo $row['stock']; ?>" required>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="update" class="btn btn-success w-100 fw-bold">Save Changes</button>
                <a href="index.php" class="btn btn-outline-secondary w-100">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>