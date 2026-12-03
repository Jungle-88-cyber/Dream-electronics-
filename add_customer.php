<?php include 'config.php'; check_login();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $stmt=$conn->prepare("INSERT INTO customers(fullname,phone,location) VALUES(?,?,?)");
    $stmt->bind_param("sss",$_POST['fullname'],$_POST['phone'],$_POST['location']);
    $stmt->execute(); header("Location: customers.php"); exit();
}
?>
<!DOCTYPE html><html><head><title>Add Customer</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php" class="active">👥 Customers</a></div>
<div class="main"><h1>Add Customer</h1><br><div class="form-box"><form method="POST">
<label>Full Name</label><input name="fullname" required>
<label>Phone</label><input name="phone" placeholder="0755..." required>
<label>Location</label><input name="location" placeholder="Kariakoo">
<button class="btn btn-green">Save Customer</button></form></div></div></body></html>