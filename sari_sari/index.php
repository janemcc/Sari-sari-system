<?php 
include 'db_connect.php'; 

// --- 1. HANDLE ADD PRODUCT ---
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $insert_sql = "INSERT INTO products (item_name, price, stock) VALUES ('$name', '$price', '$stock')";
    mysqli_query($conn, $insert_sql);
    header("Location: index.php");
    exit();
}

// --- 2. HANDLE SEARCH & FIXED ALPHABETICAL SORTING ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// This keeps your list strictly A to Z while allowing you to search
$sql = "SELECT * FROM products 
        WHERE item_name LIKE '%$search%' 
        ORDER BY item_name ASC"; 
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sari-Sari Pro | Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-container { margin-top: 40px; max-width: 1000px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .header-section { background: linear-gradient(45deg, #2ecc71, #27ae60); color: white; padding: 25px; border-radius: 15px; margin-bottom: 30px; }
    </style>
</head>
<body>

<div class="container main-container">
    
    <div class="header-section text-center shadow">
        <h1>🏪 Sari-Sari Store Manager</h1>
        <p class="mb-0">Full Inventory Control System</p>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h4 class="mb-3 text-success">Add New Item</h4>
                <form action="index.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Item Name</label>
                        <input type="text" name="item_name" class="form-control" placeholder="e.g. Piattos" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Price (₱)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Initial Stock</label>
                        <input type="number" name="stock" class="form-control" placeholder="Quantity" required>
                    </div>
                    <button type="submit" name="add_product" class="btn btn-success w-100 fw-bold">Add to Inventory</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                
                <div class="mb-4">
                    <form action="index.php" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search for an item..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary px-4">Search</button>
                        <?php if($search != ''): ?>
                            <a href="index.php" class="btn btn-outline-secondary ms-2">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <h4 class="mb-3 text-secondary">Current Inventory (A-Z)</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th class="text-center">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    $stock_text = ($row['stock'] <= 5) ? "text-danger fw-bold" : "";
                                    
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                                    echo "<td>₱" . number_format($row['price'], 2) . "</td>";
                                    echo "<td class='$stock_text'>" . $row['stock'] . "</td>";
                                    
                                    // THE MANAGE COLUMN (Sell, Edit, Delete)
echo "<td class='text-center'>
        <div class='btn-group'>
            <a href='sell_item.php?id=" . $row['id'] . "' class='btn btn-sm btn-primary'>Sell</a>
            
            <a href='edit_product.php?id=" . $row['id'] . "' class='btn btn-sm btn-success'>Edit</a>
            
            <a href='delete.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Delete this item?\")'>Delete</a>
        </div>
      </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>No items found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>