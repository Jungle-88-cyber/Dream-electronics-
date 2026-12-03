<?php include 'config.php'; check_login();
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><title>Products</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php">📊 Dashboard</a>
<a href="products.php" class="active">📱 Products</a>
<a href="sales.php">💰 Sales</a>
<a href="customers.php">👥 Customers</a>
<?php if(is_admin()){ ?><a href="reports.php">📈 Profit Report</a><?php } ?>
<a href="repairs.php">🔧 Repairs</a>
<?php if(is_admin()){ ?><a href="users.php">👤 Manage Users</a><?php } ?>
<a href="logout.php">🚪 Logout</a></div>

<div class="main"><h1>Products</h1><p>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['role']; ?>)</p><br>
<?php if(is_admin()){ ?><a href="add_product.php" class="btn btn-green">+ Add Product</a><br><br><?php } ?>
<table><tr><th>ID</th><th>Name</th><th>Category</th><th>Buying Price</th><th>Selling Price</th><th>Stock</th><th>Action</th></tr>
<?php while($r=$result->fetch_assoc()){
$pname = $r['product_name'] ?? $r['name'] ?? 'No Name';
echo "<tr><td>#{$r['id']}</td><td>{$pname}</td><td>{$r['category']}</td><td>".number_format($r['buying_price'])."</td><td>".number_format($r['selling_price'])."</td><td>{$r['stock']}</td><td>";
if(is_admin()){
  echo "<a href='edit_product.php?id={$r['id']}' class='btn btn-blue'>Edit</a> ";
  echo "<a href='delete_product.php?id={$r['id']}' onclick=\"return confirm('Delete?')\" class='btn btn-red'>Delete</a>";
} else {
  echo "<span style='color:grey'>View Only</span>";
}
echo "</td></tr>"; } ?>
</table></div></body></html>