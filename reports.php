<?php include 'config.php'; check_login(); if(!is_admin()){ header("Location: dashboard.php"); exit(); }
$sales = $conn->query("SELECT s.*, p.product_name as pname, p.buying_price FROM sales s JOIN products p ON s.product_id=p.id ORDER BY s.id DESC LIMIT 50");
$total_sales = 0; $total_profit = 0; $rows = [];
while($s=$sales->fetch_assoc()){
  $profit = ($s['total_amount'] ?? 0) - ($s['buying_price'] * $s['quantity']);
  $total_sales += $s['total_amount'];
  $total_profit += $profit;
  $rows[] = $s + ['profit'=>$profit];
}
?>
<!DOCTYPE html><html><head><title>Profit Report</title><link rel="stylesheet" href="style.css"></head><body>
<div class="sidebar"><h2>DREAM ELECTRONICS</h2><p>Kariakoo Branch</p>
<a href="dashboard.php">📊 Dashboard</a><a href="products.php">📱 Products</a><a href="sales.php">💰 Sales</a><a href="customers.php">👥 Customers</a>
<a href="reports.php" class="active">📈 Profit Report</a><a href="repairs.php">🔧 Repairs</a><a href="users.php">👤 Manage Users</a><a href="logout.php">🚪 Logout</a></div>
<div class="main"><h1>Profit Report (Admin Only)</h1><p>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['role']; ?>)</p><br>
<div style="display:flex; gap:20px;">
<div class="card" style="background:#e8f5e9;"><h3>Total Sales</h3><p style="font-size:28px; font-weight:bold;">TSh <?php echo number_format($total_sales); ?></p></div>
<div class="card" style="background:#e3f2fd;"><h3>Total Profit</h3><p style="font-size:28px; font-weight:bold; color:green;">TSh <?php echo number_format($total_profit); ?></p></div>
</div><br>
<table><tr><th>ID</th><th>Product</th><th>Qty</th><th>Total</th><th>Profit</th><th>Date</th></tr>
<?php foreach($rows as $s){ echo "<tr><td>#{$s['id']}</td><td>{$s['pname']}</td><td>{$s['quantity']}</td><td>".number_format($s['total_amount'])."</td><td style='color:green; font-weight:bold;'>".number_format($s['profit'])."</td><td>{$s['sale_date']}</td></tr>"; } ?>
</table></div></body></html>