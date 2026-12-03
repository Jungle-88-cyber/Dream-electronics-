<?php include 'config.php'; check_login();
$id=$_GET['id']; $p=$conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $stmt=$conn->prepare("UPDATE products SET product_name=?,brand=?,category=?,buying_price=?,selling_price=?,stock=?,imei=? WHERE id=?");
    $stmt->bind_param("sssddisi",$_POST['product_name'],$_POST['brand'],$_POST['category'],$_POST['buying_price'],$_POST['selling_price'],$_POST['stock'],$_POST['imei'],$id);
    $stmt->execute(); header("Location: products.php"); exit();
}
?>
<!DOCTYPE html><html><head><title>Edit</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php" class="active">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a></div>
<div class="main"><h1>Edit Product</h1><br><div class="form-box"><form method="POST">
<label>Product Name</label><input name="product_name" value="<?php echo $p['product_name']; ?>" required>
<label>Brand</label><input name="brand" value="<?php echo $p['brand']; ?>">
<label>Category</label><input name="category" value="<?php echo $p['category']; ?>">
<label>Buying Price</label><input type="number" name="buying_price" value="<?php echo $p['buying_price']; ?>">
<label>Selling Price</label><input type="number" name="selling_price" value="<?php echo $p['selling_price']; ?>">
<label>Stock</label><input type="number" name="stock" value="<?php echo $p['stock']; ?>">
<label>IMEI</label><input name="imei" value="<?php echo $p['imei']; ?>">
<button class="btn btn-yellow">Update</button></form></div></div></body></html>