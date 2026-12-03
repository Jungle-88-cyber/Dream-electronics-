<?php include 'config.php'; check_login();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $fullname = $_POST['name']; $phone = $_POST['phone']; $location = $_POST['address'];
    $stmt = $conn->prepare("INSERT INTO customers(fullname, phone, location) VALUES(?,?,?)");
    $stmt->bind_param("sss", $fullname, $phone, $location);
    $stmt->execute();
    header("Location: customers.php"); exit();
}
$customers = $conn->query("SELECT * FROM customers ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><title>Customers</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php" class="active">👥 Customers</a>
<?php if(is_admin()){ ?><a href="reports.php">📈 Profit Report</a><?php } ?>
<a href="repairs.php">🔧 Repairs</a>
<?php if(is_admin()){ ?><a href="users.php">👤 Manage Users</a><?php } ?>
<a href="logout.php">🚪 Logout</a></div>
<div class="main"><h1>Customers</h1><p>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['role']; ?>)</p><br>
<div class="form-box"><form method="POST">
<label>Full Name</label><input type="text" name="name" placeholder="e.g. Juma Mwalimu" required>
<label>Phone</label><input type="text" name="phone" placeholder="0755..." required>
<label>Address / Location</label><input type="text" name="address" placeholder="Kariakoo">
<button class="btn btn-green">Add Customer</button></form></div><br>
<table><tr><th>ID</th><th>Name</th><th>Phone</th><th>Location</th><th>Joined</th></tr>
<?php while($c=$customers->fetch_assoc()){
    echo "<tr><td>#{$c['id']}</td><td>{$c['fullname']}</td><td>{$c['phone']}</td><td>{$c['location']}</td><td>{$c['created_at']}</td></tr>";
} ?>
</table></div></body></html>