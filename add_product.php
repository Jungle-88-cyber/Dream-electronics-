<?php include 'config.php'; check_login();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $stmt=$conn->prepare("INSERT INTO products(product_name,brand,category,buying_price,selling_price,stock,imei) VALUES(?,?,?,?,?,?,?)");
    $stmt->bind_param("sssddis",$_POST['product_name'],$_POST['brand'],$_POST['category'],$_POST['buying_price'],$_POST['selling_price'],$_POST['stock'],$_POST['imei']);
    $stmt->execute(); header("Location: products.php"); exit();
}
?>
<!DOCTYPE html><html><head><title>Add Product</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php" class="active">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a><a href="logout.php">🚪 Logout</a></div>
<div class="main"><h1>Add New Product</h1><br><div class="form-box"><form method="POST">
<label>Product Name</label><input name="product_name" placeholder="e.g Samsung Galaxy A15" required>
<label>Brand</label><select name="brand"><option>Samsung</option><option>Apple</option><option>Tecno</option><option>Infinix</option><option>Xiaomi</option><option>Huawei</option><option>Other</option></select>
<label>Category</label><select name="category"><option>Phone</option><option>Accessories</option><option>Tablet</option><option>Laptop</option></select>
<label>Buying Price (TZS)</label><input type="number" name="buying_price" required>
<label>Selling Price (TZS)</label><input type="number" name="selling_price" required>
<label>Stock Quantity</label><input type="number" name="stock" required>
<label>IMEI / Serial (Optional)</label><input name="imei">
<button class="btn btn-green">Save Product</button> <a href="products.php">Cancel</a></form></div></div></body></html>