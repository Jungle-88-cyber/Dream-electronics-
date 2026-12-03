<?php include 'config.php'; check_login();
$products=$conn->query("SELECT * FROM products WHERE stock > 0");
$customers=$conn->query("SELECT * FROM customers");
$msg="";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $pid=$_POST['product_id']; $cid=$_POST['customer_id']; $qty=$_POST['quantity']; $method=$_POST['payment_method'];
    $prod=$conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
    if($prod['stock'] < $qty){ $msg="Not enough stock! Only ".$prod['stock']." left."; }
    else {
        $total = $prod['selling_price'] * $qty;
        $conn->query("INSERT INTO sales(product_id,customer_id,quantity,total_amount,payment_method) VALUES($pid,$cid,$qty,$total,'$method')");
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
        header("Location: sales.php"); exit();
    }
}
?>
<!DOCTYPE html><html><head><title>New Sale</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php" class="active">💰 Sales</a><a href="customers.php">👥 Customers</a></div>
<div class="main"><h1>New Sale</h1><br><p style="color:red"><?php echo $msg; ?></p><div class="form-box"><form method="POST">
<label>Select Product</label><select name="product_id" required><?php while($p=$products->fetch_assoc()){ echo "<option value='{$p['id']}'>{$p['product_name']} - TZS ".number_format($p['selling_price'])." (Stock: {$p['stock']})</option>"; } ?></select>
<label>Select Customer</label><select name="customer_id" required><?php while($c=$customers->fetch_assoc()){ echo "<option value='{$c['id']}'>{$c['fullname']} - {$c['phone']}</option>"; } ?></select>
<label>Quantity</label><input type="number" name="quantity" value="1" min="1" required>
<label>Payment Method</label><select name="payment_method"><option>Cash</option><option>M-Pesa</option><option>Tigo Pesa</option><option>Airtel Money</option><option>Bank Transfer</option></select>
<button class="btn btn-green">Complete Sale 💰</button></form></div></div></body></html>